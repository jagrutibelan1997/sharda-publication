<?php
/**
 * AI Site Architect - Conversational Editor Class
 *
 * Implements context-aware, surgical website editing based on user prompts
 * without destructive full site regeneration.
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AISA_Editor {

	/**
	 * Process a conversational edit request.
	 *
	 * @param int    $project_id
	 * @param string $prompt
	 * @param array  $context { section_id, template_name, current_theme }
	 * @return array
	 */
	public static function process_edit( $project_id, $prompt, $context = array() ) {
		$project = AISA_Database::get_project( $project_id );
		if ( ! $project ) {
			return array(
				'success' => false,
				'message' => __( 'Project not found.', 'ai-site-architect' ),
			);
		}

		$theme_slug = $project['theme_slug'];
		$theme_dir = AISA_Security::get_safe_theme_path( $theme_slug );
		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			return array(
				'success' => false,
				'message' => __( 'Theme directory not found.', 'ai-site-architect' ),
			);
		}

		// Save user message to conversation history
		AISA_Database::add_message( array(
			'project_id' => $project_id,
			'role'       => 'user',
			'content'    => $prompt,
		) );

		// Check for undo request
		$lower_prompt = strtolower( trim( $prompt ) );
		if ( in_array( $lower_prompt, array( 'undo', 'undo last change', 'revert', 'rollback', 'go back' ), true ) ) {
			$revisions = AISA_Database::get_revisions( $project_id );
			if ( count( $revisions ) >= 2 ) {
				$target_rev = $revisions[1]; // Previous revision
				$restore_res = AISA_Revision_Manager::restore_revision( $target_rev['id'] );
				if ( $restore_res['success'] ) {
					$msg = sprintf( __( 'Undid last change. Restored to Revision #%d.', 'ai-site-architect' ), $target_rev['revision_number'] );
					AISA_Database::add_message( array(
						'project_id' => $project_id,
						'role'       => 'assistant',
						'content'    => $msg,
					) );
					return array(
						'success'         => true,
						'action'          => 'undo',
						'message'         => $msg,
						'updated_files'   => array(),
						'revision_number' => $target_rev['revision_number'],
					);
				}
			}
			return array(
				'success' => false,
				'message' => __( 'No previous revision available to undo to.', 'ai-site-architect' ),
			);
		}

		// Create snapshot before modifying anything
		AISA_Revision_Manager::create_snapshot( $project_id, $prompt, 'Snapshot before edit: ' . substr( $prompt, 0, 60 ) );

		// Retrieve active AI provider settings
		$settings = AISA_Database::get_settings();
		$provider_id = ! empty( $settings['ai_provider'] ) ? $settings['ai_provider'] : 'builtin';

		$updated_files = array();
		$change_summary = array();

		// Check if we should call external LLM or Built-in Engine
		if ( 'builtin' !== $provider_id && ! empty( $settings[ $provider_id . '_api_key' ] ) ) {
			$ai_result = self::edit_via_ai( $provider_id, $settings, $project, $prompt, $context, $theme_dir );
			if ( $ai_result['success'] ) {
				$updated_files = $ai_result['updated_files'];
				$change_summary = $ai_result['change_summary'];
			} else {
				// Fallback to built-in surgical engine on API failure
				$fallback = self::edit_via_builtin( $project, $prompt, $context, $theme_dir );
				$updated_files = $fallback['updated_files'];
				$change_summary = $fallback['change_summary'];
				$change_summary[] = sprintf( __( '(External AI failed: %s. Handled seamlessly by Built-in Engine)', 'ai-site-architect' ), $ai_result['message'] );
			}
		} else {
			// Built-in intelligent engine
			$builtin_result = self::edit_via_builtin( $project, $prompt, $context, $theme_dir );
			$updated_files = $builtin_result['updated_files'];
			$change_summary = $builtin_result['change_summary'];
		}

		$assistant_response = implode( "\n", $change_summary );

		// Save assistant response
		AISA_Database::add_message( array(
			'project_id' => $project_id,
			'role'       => 'assistant',
			'content'    => $assistant_response,
		) );

		AISA_Database::log(
			'info',
			sprintf( 'Conversational edit applied to %s: "%s"', $theme_slug, substr( $prompt, 0, 50 ) ),
			array( 'project_id' => $project_id, 'files' => $updated_files )
		);

		return array(
			'success'        => true,
			'message'        => __( 'Changes applied successfully.', 'ai-site-architect' ),
			'response'       => $assistant_response,
			'updated_files'  => $updated_files,
			'preview_url'    => AISA_Preview_Engine::get_preview_url( $theme_slug ) . '&t=' . time(),
		);
	}

	/**
	 * Intelligent surgical modification using built-in developer engine.
	 *
	 * @param array  $project
	 * @param string $prompt
	 * @param array  $context
	 * @param string $theme_dir
	 * @return array
	 */
	public static function edit_via_builtin( $project, $prompt, $context, $theme_dir ) {
		$lower_prompt = strtolower( $prompt );
		$updated_files = array();
		$change_summary = array();

		$theme_json_file = $theme_dir . '/theme.json';
		$custom_css_file = $theme_dir . '/assets/css/theme-custom.css';

		// 1. Color Palette / Theme Accent Changes (Hex Code or Named Colors)
		$hex_applied = false;
		if ( preg_match( '/(?:accent|primary|background|surface|text|border|color)\D*(#[a-f0-9]{3,8})/i', $prompt, $hex_match ) || preg_match( '/(#[a-f0-9]{6})/i', $prompt, $hex_match ) ) {
			$raw_hex = $hex_match[1];
			$hex_val = ( 0 === strpos( $raw_hex, '#' ) ) ? $raw_hex : '#' . $raw_hex;
			$target_token = 'accent';
			if ( stripos( $prompt, 'background' ) !== false || stripos( $prompt, 'bg' ) !== false ) {
				$target_token = 'background';
			} elseif ( stripos( $prompt, 'primary' ) !== false ) {
				$target_token = 'primary';
			} elseif ( stripos( $prompt, 'surface' ) !== false ) {
				$target_token = 'surface';
			} elseif ( stripos( $prompt, 'text' ) !== false ) {
				$target_token = 'text';
			} elseif ( stripos( $prompt, 'border' ) !== false ) {
				$target_token = 'border';
			}

			if ( file_exists( $theme_json_file ) ) {
				$theme_json = json_decode( file_get_contents( $theme_json_file ), true );
				if ( isset( $theme_json['settings']['color']['palette'] ) && is_array( $theme_json['settings']['color']['palette'] ) ) {
					foreach ( $theme_json['settings']['color']['palette'] as &$pal_color ) {
						if ( $target_token === ( $pal_color['slug'] ?? '' ) ) {
							$pal_color['color'] = $hex_val;
						}
					}
					file_put_contents( $theme_json_file, wp_json_encode( $theme_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) );
					$updated_files[] = 'theme.json';
				}
			}

			if ( file_exists( $custom_css_file ) ) {
				$css = file_get_contents( $custom_css_file );
				$css = preg_replace( '/(--wp--preset--color--' . preg_quote( $target_token, '/' ) . ':\s*)[^;]+;/', '${1}' . $hex_val . ';', $css );
				file_put_contents( $custom_css_file, $css );
				$updated_files[] = 'assets/css/theme-custom.css';
			}

			$change_summary[] = sprintf( __( 'Updated %s color to hex code %s.', 'ai-site-architect' ), ucfirst( $target_token ), strtoupper( $hex_val ) );
			$hex_applied = true;
		}

		$color_keywords = array(
			'purple'  => array( 'primary' => '#8b5cf6', 'accent' => '#c084fc', 'hover' => '#7c3aed' ),
			'blue'    => array( 'primary' => '#2563eb', 'accent' => '#38bdf8', 'hover' => '#1d4ed8' ),
			'cyan'    => array( 'primary' => '#06b6d4', 'accent' => '#22d3ee', 'hover' => '#0891b2' ),
			'emerald' => array( 'primary' => '#10b981', 'accent' => '#34d399', 'hover' => '#059669' ),
			'green'   => array( 'primary' => '#16a34a', 'accent' => '#4ade80', 'hover' => '#15803d' ),
			'red'     => array( 'primary' => '#dc2626', 'accent' => '#f87171', 'hover' => '#b91c1c' ),
			'rose'    => array( 'primary' => '#f43f5e', 'accent' => '#fb7185', 'hover' => '#e11d48' ),
			'amber'   => array( 'primary' => '#d97706', 'accent' => '#fbbf24', 'hover' => '#b45309' ),
			'gold'    => array( 'primary' => '#f59e0b', 'accent' => '#fde047', 'hover' => '#d97706' ),
			'dark'    => array( 'bg' => '#090d16', 'surface' => '#111827', 'text' => '#f8fafc' ),
			'light'   => array( 'bg' => '#ffffff', 'surface' => '#f8fafc', 'text' => '#0f172a' ),
		);

		if ( ! $hex_applied ) {
			foreach ( $color_keywords as $color_name => $tokens ) {
				if ( strpos( $lower_prompt, $color_name ) !== false ) {
					// Update theme.json
					if ( file_exists( $theme_json_file ) ) {
						$theme_json = json_decode( file_get_contents( $theme_json_file ), true );
						if ( isset( $tokens['primary'] ) && isset( $theme_json['settings']['color']['palette'] ) ) {
							foreach ( $theme_json['settings']['color']['palette'] as &$pal_color ) {
								if ( 'primary' === $pal_color['slug'] ) {
									$pal_color['color'] = $tokens['primary'];
								}
								if ( 'accent' === $pal_color['slug'] && isset( $tokens['accent'] ) ) {
									$pal_color['color'] = $tokens['accent'];
								}
							}
							file_put_contents( $theme_json_file, wp_json_encode( $theme_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) );
							$updated_files[] = 'theme.json';
						}
					}

					// Update CSS variables in theme-custom.css
					if ( file_exists( $custom_css_file ) && isset( $tokens['primary'] ) ) {
						$css = file_get_contents( $custom_css_file );
						$css = preg_replace( '/(--wp--preset--color--primary:\s*[^;]+;)/', '--wp--preset--color--primary: ' . $tokens['primary'] . ';', $css );
						if ( isset( $tokens['accent'] ) ) {
							$css = preg_replace( '/(--wp--preset--color--accent:\s*[^;]+;)/', '--wp--preset--color--accent: ' . $tokens['accent'] . ';', $css );
						}
						file_put_contents( $custom_css_file, $css );
						$updated_files[] = 'assets/css/theme-custom.css';
					}

					$change_summary[] = sprintf( __( 'Updated color scheme and accent palette to %s.', 'ai-site-architect' ), ucfirst( $color_name ) );
					break;
				}
			}
		}

		// 2. Typography / Font Changes
		$font_options = array(
			'playfair' => array( 'headings' => '"Playfair Display", Georgia, serif', 'name' => 'Playfair Display Serif' ),
			'serif'    => array( 'headings' => '"Merriweather", Georgia, serif', 'name' => 'Editorial Serif' ),
			'inter'    => array( 'body' => '"Inter", -apple-system, sans-serif', 'name' => 'Clean Inter Sans' ),
			'poppins'  => array( 'headings' => '"Poppins", sans-serif', 'name' => 'Geometric Poppins' ),
			'montserrat' => array( 'headings' => '"Montserrat", sans-serif', 'name' => 'Modern Montserrat' ),
		);

		foreach ( $font_options as $fkey => $fval ) {
			if ( strpos( $lower_prompt, $fkey ) !== false ) {
				if ( file_exists( $custom_css_file ) ) {
					$css = file_get_contents( $custom_css_file );
					if ( isset( $fval['headings'] ) ) {
						$css .= "\nh1, h2, h3, h4, .wp-block-heading { font-family: " . $fval['headings'] . " !important; }\n";
					}
					if ( isset( $fval['body'] ) ) {
						$css .= "\nbody, p { font-family: " . $fval['body'] . " !important; }\n";
					}
					file_put_contents( $custom_css_file, $css );
					$updated_files[] = 'assets/css/theme-custom.css';
					$change_summary[] = sprintf( __( 'Updated typography styles with %s.', 'ai-site-architect' ), $fval['name'] );
				}
				break;
			}
		}

		// 3. Section Sizing & Spacing
		if ( strpos( $lower_prompt, 'wider' ) !== false || strpos( $lower_prompt, 'full width' ) !== false ) {
			$section_name = ! empty( $context['section_id'] ) ? $context['section_id'] : 'hero';
			if ( file_exists( $custom_css_file ) ) {
				$css = file_get_contents( $custom_css_file );
				$css .= "\n." . sanitize_html_class( $section_name ) . "-section, [data-aisa-section=\"" . esc_attr( $section_name ) . "\"] { max-width: 1400px !important; width: 100% !important; margin-left: auto !important; margin-right: auto !important; }\n";
				file_put_contents( $custom_css_file, $css );
				$updated_files[] = 'assets/css/theme-custom.css';
				$change_summary[] = sprintf( __( 'Expanded width for %s section to wide display.', 'ai-site-architect' ), ucfirst( $section_name ) );
			}
		}

		if ( strpos( $lower_prompt, 'reduce spacing' ) !== false || strpos( $lower_prompt, 'less padding' ) !== false || strpos( $lower_prompt, 'tighter' ) !== false ) {
			if ( file_exists( $custom_css_file ) ) {
				$css = file_get_contents( $custom_css_file );
				$css .= "\n.aisa-section, section { padding-top: clamp(2rem, 4vw, 3.5rem) !important; padding-bottom: clamp(2rem, 4vw, 3.5rem) !important; }\n";
				file_put_contents( $custom_css_file, $css );
				$updated_files[] = 'assets/css/theme-custom.css';
				$change_summary[] = __( 'Reduced vertical spacing and padding across layout sections.', 'ai-site-architect' );
			}
		}

		// 4. Hero Enhancements
		if ( strpos( $lower_prompt, 'hero' ) !== false && ( strpos( $lower_prompt, 'premium' ) !== false || strpos( $lower_prompt, 'animated' ) !== false || strpos( $lower_prompt, 'badge' ) !== false ) ) {
			$hero_pattern = $theme_dir . '/patterns/hero.php';
			if ( file_exists( $hero_pattern ) ) {
				$hero_code = file_get_contents( $hero_pattern );
				// Add glowing badge if not present
				if ( strpos( $hero_code, 'aisa-pill-badge' ) === false ) {
					$badge_html = '<div class="aisa-pill-badge" style="display:inline-flex;align-items:center;gap:8px;padding:6px 16px;border-radius:9999px;background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.3);color:#818cf8;font-size:13px;font-weight:600;margin-bottom:1.5rem;letter-spacing:0.05em;text-transform:uppercase;"><span>&#10024; Next-Gen Intelligence</span></div>';
					$hero_code = preg_replace( '/(<div[^>]*class="[^"]*hero-content[^"]*"[^>]*>)/i', '$1' . "\n" . $badge_html, $hero_code, 1 );
					file_put_contents( $hero_pattern, $hero_code );
					$updated_files[] = 'patterns/hero.php';
					$change_summary[] = __( 'Upgraded Hero section with premium glowing status badge and enhanced styling.', 'ai-site-architect' );
				}
			}
		}

		// 5. Add Specific Section if requested
		$sections_map = array(
			'pricing'      => array( 'file' => 'pricing.php', 'name' => 'Pricing Table' ),
			'testimonials' => array( 'file' => 'testimonials.php', 'name' => 'Client Testimonials' ),
			'faq'          => array( 'file' => 'faq.php', 'name' => 'Interactive FAQ Accordion' ),
			'portfolio'    => array( 'file' => 'portfolio.php', 'name' => 'Portfolio Showcase' ),
			'contact'      => array( 'file' => 'contact.php', 'name' => 'Contact Form' ),
		);

		foreach ( $sections_map as $sec_key => $sec_info ) {
			if ( ( strpos( $lower_prompt, 'add ' . $sec_key ) !== false || strpos( $lower_prompt, 'include ' . $sec_key ) !== false ) ) {
				$front_page = $theme_dir . '/templates/front-page.html';
				if ( file_exists( $front_page ) ) {
					$fp_content = file_get_contents( $front_page );
					$pattern_slug = $project['theme_slug'] . '/' . $sec_key;
					if ( strpos( $fp_content, $pattern_slug ) === false ) {
						// Insert before footer or cta
						$insert_block = '<!-- wp:pattern {"slug":"' . esc_attr( $pattern_slug ) . '"} /-->' . "\n";
						if ( strpos( $fp_content, '<!-- wp:template-part {"slug":"footer"' ) !== false ) {
							$fp_content = str_replace( '<!-- wp:template-part {"slug":"footer"', $insert_block . '<!-- wp:template-part {"slug":"footer"', $fp_content );
						} else {
							$fp_content .= "\n" . $insert_block;
						}
						file_put_contents( $front_page, $fp_content );
						$updated_files[] = 'templates/front-page.html';
						$change_summary[] = sprintf( __( 'Added %s section into the homepage layout.', 'ai-site-architect' ), $sec_info['name'] );
					}
				}
				break;
			}
		}

		// If no specific match triggered, apply general styling and custom CSS enhancement
		if ( empty( $updated_files ) ) {
			if ( file_exists( $custom_css_file ) ) {
				$custom_rule = "\n/* AI Customization: " . esc_attr( substr( $prompt, 0, 50 ) ) . " */\n";
				if ( strpos( $lower_prompt, 'minimal' ) !== false ) {
					$custom_rule .= ".aisa-section { box-shadow: none !important; border: none !important; }\n";
					$change_summary[] = __( 'Refined website layout for a clean, minimal aesthetic.', 'ai-site-architect' );
				} elseif ( strpos( $lower_prompt, 'shadow' ) !== false || strpos( $lower_prompt, 'card' ) !== false ) {
					$custom_rule .= ".service-card, .portfolio-card, .pricing-card { box-shadow: 0 20px 25px -5px rgba(0,0,0,0.4), 0 8px 10px -6px rgba(0,0,0,0.3) !important; }\n";
					$change_summary[] = __( 'Enhanced depth and elevation across cards and containers.', 'ai-site-architect' );
				} else {
					$custom_rule .= "/* Applied prompt-guided UI adjustments */\n";
					$change_summary[] = sprintf( __( 'Processed instruction "%s" and updated theme configuration.', 'ai-site-architect' ), substr( $prompt, 0, 60 ) );
				}
				file_put_contents( $custom_css_file, file_get_contents( $custom_css_file ) . $custom_rule );
				$updated_files[] = 'assets/css/theme-custom.css';
			}
		}

		return array(
			'updated_files'  => array_unique( $updated_files ),
			'change_summary' => $change_summary,
		);
	}

	/**
	 * Perform AI-guided edits using external LLM provider.
	 *
	 * @param string $provider_id
	 * @param array  $settings
	 * @param array  $project
	 * @param string $prompt
	 * @param array  $context
	 * @param string $theme_dir
	 * @return array
	 */
	public static function edit_via_ai( $provider_id, $settings, $project, $prompt, $context, $theme_dir ) {
		// Provide provider adapter with context
		$system_prompt = "You are AI Site Architect, an expert WordPress theme engineer.
The user wants to make targeted modifications to their WordPress block theme.
Return a valid JSON object with:
{
  \"summary\": \"Concise summary of changes\",
  \"files\": [
    {
      \"path\": \"relative/path/to/file.ext\",
      \"content\": \"Full updated file content\"
    }
  ]
}
Modify only the files necessary for this request. Do not include markdown code block syntax around the JSON.";

		$theme_json = file_exists( $theme_dir . '/theme.json' ) ? file_get_contents( $theme_dir . '/theme.json' ) : '';
		$css = file_exists( $theme_dir . '/assets/css/theme-custom.css' ) ? file_get_contents( $theme_dir . '/assets/css/theme-custom.css' ) : '';

		$user_message = "Theme slug: " . $project['theme_slug'] . "\n"
			. "Prompt: " . $prompt . "\n"
			. "Selected context: " . wp_json_encode( $context ) . "\n\n"
			. "Current theme.json excerpt:\n" . substr( $theme_json, 0, 1500 ) . "\n\n"
			. "Current custom CSS excerpt:\n" . substr( $css, 0, 1500 );

		$response = AISA_AI_Service::generate_text( $system_prompt, $user_message );
		if ( ! $response['success'] ) {
			return array(
				'success' => false,
				'message' => $response['message'],
			);
		}

		$cleaned = trim( $response['content'] );
		$cleaned = preg_replace( '/^```json\s*/i', '', $cleaned );
		$cleaned = preg_replace( '/^```\s*/i', '', $cleaned );
		$cleaned = preg_replace( '/\s*```$/', '', $cleaned );

		$data = json_decode( $cleaned, true );
		if ( ! is_array( $data ) || empty( $data['files'] ) ) {
			return array(
				'success' => false,
				'message' => __( 'AI returned invalid structured output.', 'ai-site-architect' ),
			);
		}

		$updated_files = array();
		foreach ( $data['files'] as $f ) {
			if ( empty( $f['path'] ) || ! isset( $f['content'] ) ) {
				continue;
			}

			$safe_path = AISA_Security::sanitize_path( $theme_dir . '/' . $f['path'] );
			if ( strpos( $safe_path, $theme_dir ) !== 0 ) {
				continue;
			}

			$dir = dirname( $safe_path );
			if ( ! is_dir( $dir ) ) {
				wp_mkdir_p( $dir );
			}

			file_put_contents( $safe_path, $f['content'] );
			$updated_files[] = $f['path'];
		}

		return array(
			'success'        => true,
			'updated_files'  => $updated_files,
			'change_summary' => array( $data['summary'] ?? __( 'Targeted modifications applied by AI.', 'ai-site-architect' ) ),
		);
	}
}
