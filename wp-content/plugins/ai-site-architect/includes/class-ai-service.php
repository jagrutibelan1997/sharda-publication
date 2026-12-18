<?php
/**
 * AI Service Manager and Provider Adapters.
 *
 * @package AI_Site_Architect
 */

namespace AISiteArchitect;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AI_Service
 */
class AI_Service {

	/**
	 * Settings option name.
	 */
	const OPTION_KEY = 'aisa_ai_settings';

	/**
	 * Get supported AI providers metadata.
	 *
	 * @return array
	 */
	public static function get_supported_providers() {
		return array(
			'builtin'   => array( 'name' => 'Built-in Intelligent Engine', 'requires_key' => false ),
			'openai'    => array( 'name' => 'OpenAI', 'requires_key' => true ),
			'anthropic' => array( 'name' => 'Anthropic Claude', 'requires_key' => true ),
			'gemini'    => array( 'name' => 'Google Gemini', 'requires_key' => true ),
			'ollama'    => array( 'name' => 'Ollama (Local)', 'requires_key' => false ),
		);
	}

	/**
	 * Get current AI configuration settings with decrypted keys.
	 *
	 * @return array
	 */
	public static function get_settings() {
		$defaults = array(
			'provider'           => 'builtin',
			'ai_provider'        => 'builtin',
			'openai_key'         => '',
			'openai_api_key'     => '',
			'openai_model'       => 'gpt-4o',
			'anthropic_key'      => '',
			'anthropic_api_key'  => '',
			'anthropic_model'    => 'claude-3-5-sonnet-20241022',
			'gemini_key'         => '',
			'gemini_api_key'     => '',
			'gemini_model'       => 'gemini-2.0-flash',
			'ollama_url'         => 'http://localhost:11434',
			'ollama_endpoint'    => 'http://localhost:11434',
			'ollama_model'       => 'llama3.3',
			'generation_timeout' => 120,
			'temperature'        => 0.7,
			'max_tokens'         => 4000,
			'total_tokens_used'  => 0,
		);

		$saved = get_option( self::OPTION_KEY, array() );
		$settings = wp_parse_args( $saved, $defaults );

		// Decrypt keys.
		$settings['openai_key']    = Security::decrypt( $settings['openai_key'] );
		$settings['anthropic_key'] = Security::decrypt( $settings['anthropic_key'] );
		$settings['gemini_key']    = Security::decrypt( $settings['gemini_key'] );

		// Sync aliases
		$settings['ai_provider']       = $settings['provider'];
		$settings['openai_api_key']    = $settings['openai_key'];
		$settings['anthropic_api_key'] = $settings['anthropic_key'];
		$settings['gemini_api_key']    = $settings['gemini_key'];
		$settings['ollama_endpoint']   = $settings['ollama_url'];

		return $settings;
	}

	/**
	 * Get masked settings safe for frontend UI.
	 *
	 * @return array
	 */
	public static function get_masked_settings() {
		$settings = self::get_settings();
		return array(
			'provider'          => $settings['provider'],
			'ai_provider'       => $settings['provider'],
			'openai_key'        => Security::mask_api_key( $settings['openai_key'] ),
			'openai_api_key'    => Security::mask_api_key( $settings['openai_key'] ),
			'openai_key_set'    => ! empty( $settings['openai_key'] ),
			'openai_has_key'    => ! empty( $settings['openai_key'] ),
			'openai_model'      => $settings['openai_model'],
			'anthropic_key'     => Security::mask_api_key( $settings['anthropic_key'] ),
			'anthropic_api_key' => Security::mask_api_key( $settings['anthropic_key'] ),
			'anthropic_key_set' => ! empty( $settings['anthropic_key'] ),
			'anthropic_has_key' => ! empty( $settings['anthropic_key'] ),
			'anthropic_model'   => $settings['anthropic_model'],
			'gemini_key'        => Security::mask_api_key( $settings['gemini_key'] ),
			'gemini_api_key'    => Security::mask_api_key( $settings['gemini_key'] ),
			'gemini_key_set'    => ! empty( $settings['gemini_key'] ),
			'gemini_has_key'    => ! empty( $settings['gemini_key'] ),
			'gemini_model'      => $settings['gemini_model'],
			'ollama_url'        => $settings['ollama_url'],
			'ollama_endpoint'   => $settings['ollama_url'],
			'ollama_model'      => $settings['ollama_model'],
			'generation_timeout'=> (int) $settings['generation_timeout'],
			'temperature'       => (float) $settings['temperature'],
			'max_tokens'        => (int) $settings['max_tokens'],
			'total_tokens_used' => (int) $settings['total_tokens_used'],
		);
	}

	/**
	 * Save settings with encrypted keys.
	 *
	 * @param array $new_settings Settings from admin form.
	 * @return bool
	 */
	public static function save_settings( $new_settings ) {
		$current = self::get_settings();

		// Update provider.
		if ( isset( $new_settings['provider'] ) ) {
			$current['provider'] = sanitize_text_field( $new_settings['provider'] );
		} elseif ( isset( $new_settings['ai_provider'] ) ) {
			$current['provider'] = sanitize_text_field( $new_settings['ai_provider'] );
		}

		// Handle keys (if masked or untouched, retain existing decrypted key).
		$keys = array(
			'openai_key'    => array( 'openai_key', 'openai_api_key' ),
			'anthropic_key' => array( 'anthropic_key', 'anthropic_api_key' ),
			'gemini_key'    => array( 'gemini_key', 'gemini_api_key' ),
		);
		foreach ( $keys as $std_key => $aliases ) {
			foreach ( $aliases as $alias ) {
				if ( isset( $new_settings[ $alias ] ) ) {
					$val = trim( $new_settings[ $alias ] );
					// If user entered a new key not containing mask character '•'.
					if ( ! empty( $val ) && false === strpos( $val, '•' ) ) {
						$current[ $std_key ] = $val;
					} elseif ( empty( $val ) ) {
						$current[ $std_key ] = '';
					}
					break;
				}
			}
		}

		// Models & limits.
		if ( isset( $new_settings['openai_model'] ) ) {
			$current['openai_model'] = sanitize_text_field( $new_settings['openai_model'] );
		}
		if ( isset( $new_settings['anthropic_model'] ) ) {
			$current['anthropic_model'] = sanitize_text_field( $new_settings['anthropic_model'] );
		}
		if ( isset( $new_settings['gemini_model'] ) ) {
			$current['gemini_model'] = sanitize_text_field( $new_settings['gemini_model'] );
		}
		if ( isset( $new_settings['ollama_url'] ) ) {
			$current['ollama_url'] = esc_url_raw( $new_settings['ollama_url'] );
		} elseif ( isset( $new_settings['ollama_endpoint'] ) ) {
			$current['ollama_url'] = esc_url_raw( $new_settings['ollama_endpoint'] );
		}
		if ( isset( $new_settings['ollama_model'] ) ) {
			$current['ollama_model'] = sanitize_text_field( $new_settings['ollama_model'] );
		}
		if ( isset( $new_settings['generation_timeout'] ) ) {
			$current['generation_timeout'] = absint( $new_settings['generation_timeout'] );
		}
		if ( isset( $new_settings['temperature'] ) ) {
			$current['temperature'] = max( 0.0, min( 1.0, (float) $new_settings['temperature'] ) );
		}
		if ( isset( $new_settings['max_tokens'] ) ) {
			$current['max_tokens'] = max( 500, min( 8000, (int) $new_settings['max_tokens'] ) );
		}

		// Encrypt sensitive keys before saving to DB.
		$to_save = array(
			'provider'           => $current['provider'],
			'openai_key'         => Security::encrypt( $current['openai_key'] ),
			'openai_model'       => $current['openai_model'],
			'anthropic_key'      => Security::encrypt( $current['anthropic_key'] ),
			'anthropic_model'    => $current['anthropic_model'],
			'gemini_key'         => Security::encrypt( $current['gemini_key'] ),
			'gemini_model'       => $current['gemini_model'],
			'ollama_url'         => $current['ollama_url'],
			'ollama_model'       => $current['ollama_model'],
			'generation_timeout' => $current['generation_timeout'],
			'temperature'        => $current['temperature'],
			'max_tokens'         => $current['max_tokens'],
			'total_tokens_used'  => $current['total_tokens_used'],
		);

		return update_option( self::OPTION_KEY, $to_save, false );
	}

	/**
	 * Alias for save_settings.
	 *
	 * @param array $new_settings
	 * @return bool
	 */
	public static function update_settings( $new_settings ) {
		return self::save_settings( $new_settings );
	}

	/**
	 * Dispatch generation request to appropriate provider.
	 *
	 * @param string $prompt Prompt string.
	 * @param string $system_prompt System prompt instructions.
	 * @param array  $options Optional overrides.
	 * @return array
	 */
	public static function generate( $prompt, $system_prompt = '', $options = array() ) {
		$settings = self::get_settings();
		$provider = ! empty( $options['provider'] ) ? $options['provider'] : $settings['provider'];

		// Route to provider adapter.
		switch ( $provider ) {
			case 'openai':
				if ( ! empty( $settings['openai_key'] ) ) {
					return self::call_openai( $prompt, $system_prompt, $settings, $options );
				}
				break;

			case 'anthropic':
				if ( ! empty( $settings['anthropic_key'] ) ) {
					return self::call_anthropic( $prompt, $system_prompt, $settings, $options );
				}
				break;

			case 'gemini':
				if ( ! empty( $settings['gemini_key'] ) ) {
					return self::call_gemini( $prompt, $system_prompt, $settings, $options );
				}
				break;

			case 'ollama':
				if ( ! empty( $settings['ollama_url'] ) ) {
					return self::call_ollama( $prompt, $system_prompt, $settings, $options );
				}
				break;
		}

		// Default fallback: Built-in Offline Intelligent Developer Engine.
		return self::call_builtin_engine( $prompt, $system_prompt, $options );
	}

	/**
	 * Call OpenAI Chat Completion API.
	 */
	private static function call_openai( $prompt, $system_prompt, $settings, $options ) {
		$model = ! empty( $options['model'] ) ? $options['model'] : $settings['openai_model'];
		$url   = 'https://api.openai.com/v1/chat/completions';

		$messages = array();
		if ( ! empty( $system_prompt ) ) {
			$messages[] = array(
				'role'    => 'system',
				'content' => $system_prompt,
			);
		}
		$messages[] = array(
			'role'    => 'user',
			'content' => $prompt,
		);

		$body = array(
			'model'       => $model,
			'messages'    => $messages,
			'temperature' => (float) $settings['temperature'],
			'max_tokens'  => (int) $settings['max_tokens'],
		);

		$res = wp_remote_post( $url, array(
			'timeout' => 60,
			'headers' => array(
				'Authorization' => 'Bearer ' . $settings['openai_key'],
				'Content-Type'  => 'application/json',
			),
			'body'    => wp_json_encode( $body ),
		) );

		if ( is_wp_error( $res ) ) {
			return array(
				'success' => false,
				'error'   => $res->get_error_message(),
				'text'    => '',
			);
		}

		$status = wp_remote_retrieve_response_code( $res );
		$data   = json_decode( wp_remote_retrieve_body( $res ), true );

		if ( 200 !== $status || empty( $data['choices'][0]['message']['content'] ) ) {
			$msg = ! empty( $data['error']['message'] ) ? $data['error']['message'] : "OpenAI error (HTTP $status)";
			return array(
				'success' => false,
				'error'   => $msg,
				'text'    => '',
			);
		}

		self::record_token_usage( isset( $data['usage']['total_tokens'] ) ? (int) $data['usage']['total_tokens'] : 0 );

		return array(
			'success' => true,
			'text'    => trim( $data['choices'][0]['message']['content'] ),
			'tokens'  => isset( $data['usage']['total_tokens'] ) ? (int) $data['usage']['total_tokens'] : 0,
			'model'   => $model,
		);
	}

	/**
	 * Call Anthropic Claude API.
	 */
	private static function call_anthropic( $prompt, $system_prompt, $settings, $options ) {
		$model = ! empty( $options['model'] ) ? $options['model'] : $settings['anthropic_model'];
		$url   = 'https://api.anthropic.com/v1/messages';

		$body = array(
			'model'      => $model,
			'messages'   => array(
				array( 'role' => 'user', 'content' => $prompt ),
			),
			'max_tokens' => (int) $settings['max_tokens'],
		);

		if ( ! empty( $system_prompt ) ) {
			$body['system'] = $system_prompt;
		}

		$res = wp_remote_post( $url, array(
			'timeout' => 60,
			'headers' => array(
				'x-api-key'         => $settings['anthropic_key'],
				'anthropic-version' => '2023-06-01',
				'Content-Type'      => 'application/json',
			),
			'body'    => wp_json_encode( $body ),
		) );

		if ( is_wp_error( $res ) ) {
			return array(
				'success' => false,
				'error'   => $res->get_error_message(),
				'text'    => '',
			);
		}

		$status = wp_remote_retrieve_response_code( $res );
		$data   = json_decode( wp_remote_retrieve_body( $res ), true );

		if ( 200 !== $status || empty( $data['content'][0]['text'] ) ) {
			$msg = ! empty( $data['error']['message'] ) ? $data['error']['message'] : "Anthropic error (HTTP $status)";
			return array(
				'success' => false,
				'error'   => $msg,
				'text'    => '',
			);
		}

		$tokens = ( isset( $data['usage']['input_tokens'] ) ? $data['usage']['input_tokens'] : 0 ) + ( isset( $data['usage']['output_tokens'] ) ? $data['usage']['output_tokens'] : 0 );
		self::record_token_usage( $tokens );

		return array(
			'success' => true,
			'text'    => trim( $data['content'][0]['text'] ),
			'tokens'  => $tokens,
			'model'   => $model,
		);
	}

	/**
	 * Call Google Gemini API.
	 */
	private static function call_gemini( $prompt, $system_prompt, $settings, $options ) {
		$model = ! empty( $options['model'] ) ? $options['model'] : $settings['gemini_model'];
		$key   = $settings['gemini_key'];
		$url   = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}";

		$parts = array();
		if ( ! empty( $system_prompt ) ) {
			$parts[] = array( 'text' => "SYSTEM INSTRUCTIONS:\n" . $system_prompt . "\n\nUSER PROMPT:\n" );
		}
		$parts[] = array( 'text' => $prompt );

		$body = array(
			'contents' => array(
				array( 'parts' => $parts ),
			),
			'generationConfig' => array(
				'temperature'     => (float) $settings['temperature'],
				'maxOutputTokens' => (int) $settings['max_tokens'],
			),
		);

		$res = wp_remote_post( $url, array(
			'timeout' => 60,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $body ),
		) );

		if ( is_wp_error( $res ) ) {
			return array(
				'success' => false,
				'error'   => $res->get_error_message(),
				'text'    => '',
			);
		}

		$status = wp_remote_retrieve_response_code( $res );
		$data   = json_decode( wp_remote_retrieve_body( $res ), true );

		if ( 200 !== $status || empty( $data['candidates'][0]['content']['parts'][0]['text'] ) ) {
			$msg = ! empty( $data['error']['message'] ) ? $data['error']['message'] : "Gemini error (HTTP $status)";
			return array(
				'success' => false,
				'error'   => $msg,
				'text'    => '',
			);
		}

		return array(
			'success' => true,
			'text'    => trim( $data['candidates'][0]['content']['parts'][0]['text'] ),
			'tokens'  => 0,
			'model'   => $model,
		);
	}

	/**
	 * Call Ollama Local API.
	 */
	private static function call_ollama( $prompt, $system_prompt, $settings, $options ) {
		$model = ! empty( $options['model'] ) ? $options['model'] : $settings['ollama_model'];
		$url   = rtrim( $settings['ollama_url'], '/' ) . '/api/chat';

		$messages = array();
		if ( ! empty( $system_prompt ) ) {
			$messages[] = array( 'role' => 'system', 'content' => $system_prompt );
		}
		$messages[] = array( 'role' => 'user', 'content' => $prompt );

		$body = array(
			'model'    => $model,
			'messages' => $messages,
			'stream'   => false,
		);

		$res = wp_remote_post( $url, array(
			'timeout' => 60,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $body ),
		) );

		if ( is_wp_error( $res ) ) {
			return array(
				'success' => false,
				'error'   => $res->get_error_message(),
				'text'    => '',
			);
		}

		$status = wp_remote_retrieve_response_code( $res );
		$data   = json_decode( wp_remote_retrieve_body( $res ), true );

		if ( 200 !== $status || empty( $data['message']['content'] ) ) {
			return array(
				'success' => false,
				'error'   => "Ollama local API error (HTTP $status)",
				'text'    => '',
			);
		}

		return array(
			'success' => true,
			'text'    => trim( $data['message']['content'] ),
			'tokens'  => 0,
			'model'   => $model,
		);
	}

	/**
	 * Built-in Offline Intelligent Developer Engine.
	 * Acts as an expert WordPress theme architect capable of interpreting any prompt
	 * and generating bespoke, highly-structured theme plans and code even when offline.
	 */
	private static function call_builtin_engine( $prompt, $system_prompt, $options ) {
		$planner = new Planner();
		$plan = $planner->create_plan( $prompt );

		return array(
			'success' => true,
			'text'    => wp_json_encode( $plan ),
			'tokens'  => 0,
			'model'   => 'Built-in Intelligent Developer Engine (Offline)',
		);
	}

	/**
	 * Track token usage in settings.
	 */
	private static function record_token_usage( $tokens ) {
		if ( $tokens <= 0 ) {
			return;
		}
		$settings = self::get_settings();
		$settings['total_tokens_used'] = (int) $settings['total_tokens_used'] + $tokens;
		self::save_settings( $settings );
	}

	/**
	 * Test provider connection.
	 *
	 * @param string $provider Provider name.
	 * @return array
	 */
	public static function test_connection( $provider = '', $override_key = '' ) {
		$settings = self::get_settings();
		$provider = ! empty( $provider ) ? $provider : $settings['provider'];

		if ( 'builtin' === $provider ) {
			return array(
				'success' => true,
				'message' => __( 'Built-in Intelligent Developer Engine is ready to generate themes offline!', 'ai-site-architect' ),
			);
		}

		if ( ! empty( $override_key ) ) {
			$settings[ $provider . '_key' ] = $override_key;
		}

		$test_prompt = 'Say hello in 5 words.';
		$res = self::generate( $test_prompt, 'Be brief.', array( 'provider' => $provider, 'max_tokens' => 20 ) );

		if ( $res['success'] ) {
			return array(
				'success' => true,
				'message' => sprintf( __( 'Connection verified successfully! Response: "%s"', 'ai-site-architect' ), esc_html( $res['text'] ) ),
			);
		}

		return array(
			'success' => false,
			'message' => sprintf( __( 'Connection failed: %s', 'ai-site-architect' ), esc_html( $res['error'] ) ),
		);
	}

	/**
	 * Text generation helper alias.
	 */
	public static function generate_text( $system_prompt, $user_message, $options = array() ) {
		$res = self::generate( $user_message, $system_prompt, $options );
		return array(
			'success' => $res['success'],
			'content' => isset( $res['text'] ) ? $res['text'] : '',
			'message' => isset( $res['error'] ) ? $res['error'] : '',
		);
	}
}

// Global class alias for cross-compatibility
if ( ! class_exists( 'AISA_AI_Service' ) ) {
	class_alias( 'AISiteArchitect\AI_Service', 'AISA_AI_Service' );
}
