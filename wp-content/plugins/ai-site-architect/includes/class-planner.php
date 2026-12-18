<?php
/**
 * AI Website Planner and Requirements Analyzer.
 *
 * @package AI_Site_Architect
 */

namespace AISiteArchitect;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Planner
 */
class Planner {

	/**
	 * Create a structured website plan from a natural language prompt.
	 *
	 * @param string $prompt User prompt.
	 * @return array Structured plan data.
	 */
	public function create_plan( $prompt ) {
		$prompt_lower = strtolower( $prompt );

		// 1. Identify Niche and Topic.
		$niche = $this->detect_niche( $prompt_lower );

		// 2. Determine Aesthetic and Color Palette.
		$design_system = $this->generate_design_system( $prompt_lower, $niche );

		// 3. Determine Site Structure and Pages.
		$pages = $this->plan_pages( $prompt_lower, $niche );

		// 4. Derive Theme metadata.
		$theme_name = $this->generate_theme_title( $prompt, $niche );
		$theme_slug = Security::sanitize_theme_slug( 'aisa-' . sanitize_title( $theme_name ) );
		if ( empty( $theme_slug ) || 'aisa-' === $theme_slug ) {
			$theme_slug = 'aisa-theme-' . substr( md5( $prompt . microtime() ), 0, 6 );
		}

		return array(
			'theme_name'        => $theme_name,
			'theme_slug'        => $theme_slug,
			'theme_type'        => 'block',
			'niche'             => $niche['name'],
			'description'       => $niche['description'],
			'design_system'     => $design_system,
			'pages'             => $pages,
			'template_parts'    => array(
				array( 'slug' => 'header', 'title' => 'Header Navigation', 'area' => 'header' ),
				array( 'slug' => 'footer', 'title' => 'Global Footer', 'area' => 'footer' ),
			),
			'features'          => array(
				'responsive_navigation' => true,
				'dark_mode_supported'   => $design_system['is_dark'],
				'animated_hero'         => true,
				'testimonials_slider'   => true,
				'pricing_matrix'        => true,
				'contact_form'          => true,
				'seo_semantic_markup'   => true,
				'wcag_accessibility'    => true,
			),
			'estimated_files'   => 14,
			'created_at'        => current_time( 'mysql' ),
		);
	}

	/**
	 * Detect website industry or niche from prompt keywords.
	 */
	private function detect_niche( $prompt ) {
		$niches = array(
			'marketing_agency' => array(
				'keywords'    => array( 'agency', 'marketing', 'digital marketing', 'creative', 'advertising', 'branding', 'media' ),
				'name'        => 'Digital Marketing & Creative Agency',
				'description' => 'High-conversion agency platform with dynamic case studies, service cards, interactive testimonials, and client lead capture.',
				'slug'        => 'marketing-agency',
			),
			'saas' => array(
				'keywords'    => array( 'saas', 'software', 'app', 'platform', 'ai tool', 'cloud', 'tech startup' ),
				'name'        => 'SaaS & Technology Startup',
				'description' => 'Modern product landing page with interactive feature highlights, pricing tiers, integrations showcase, and user trial signup.',
				'slug'        => 'saas-startup',
			),
			'portfolio' => array(
				'keywords'    => array( 'portfolio', 'freelancer', 'designer', 'developer', 'photographer', 'artist', 'resume' ),
				'name'        => 'Creative Portfolio & Showcase',
				'description' => 'Visual personal showcase featuring project case studies, client accolades, creative skills matrix, and direct contact portal.',
				'slug'        => 'creative-portfolio',
			),
			'ecommerce' => array(
				'keywords'    => array( 'shop', 'store', 'ecommerce', 'products', 'boutique', 'fashion', 'merch' ),
				'name'        => 'Modern Retail & E-Commerce',
				'description' => 'Visual storefront with featured product hero, category collections, trust badges, customer reviews, and promo banners.',
				'slug'        => 'ecommerce-store',
			),
			'restaurant' => array(
				'keywords'    => array( 'restaurant', 'cafe', 'coffee', 'bakery', 'food', 'bar', 'bistro', 'dining' ),
				'name'        => 'Culinary Bistro & Restaurant',
				'description' => 'Sensory dining experience with curated menu showcase, reservation booking form, chef highlights, and location details.',
				'slug'        => 'culinary-restaurant',
			),
			'fitness' => array(
				'keywords'    => array( 'fitness', 'gym', 'trainer', 'wellness', 'yoga', 'workout', 'sports' ),
				'name'        => 'Fitness & High-Performance Training',
				'description' => 'High-energy fitness hub featuring trainer profiles, class schedules, membership pricing, and trial session registration.',
				'slug'        => 'fitness-training',
			),
			'corporate' => array(
				'keywords'    => array( 'corporate', 'consulting', 'finance', 'law', 'consultant', 'business', 'enterprise', 'advisory' ),
				'name'        => 'Enterprise Corporate & Advisory',
				'description' => 'Authoritative corporate website presenting practice areas, executive leadership, client case studies, and corporate contact.',
				'slug'        => 'enterprise-corporate',
			),
		);

		foreach ( $niches as $n ) {
			foreach ( $n['keywords'] as $kw ) {
				if ( false !== strpos( $prompt, $kw ) ) {
					return $n;
				}
			}
		}

		// Default versatile digital agency.
		return $niches['marketing_agency'];
	}

	/**
	 * Generate cohesive design tokens, palette, and typography.
	 */
	private function generate_design_system( $prompt, $niche ) {
		$is_dark = ( false !== strpos( $prompt, 'dark' ) ) || ( false !== strpos( $prompt, 'black' ) ) || ( false !== strpos( $prompt, 'night' ) );

		// Custom color overrides if specified in prompt.
		$accent_color = '#6366F1'; // Default Indigo
		if ( false !== strpos( $prompt, 'purple' ) || false !== strpos( $prompt, 'violet' ) ) {
			$accent_color = '#8B5CF6';
		} elseif ( false !== strpos( $prompt, 'blue' ) || false !== strpos( $prompt, 'cyan' ) ) {
			$accent_color = '#2563EB';
		} elseif ( false !== strpos( $prompt, 'emerald' ) || false !== strpos( $prompt, 'green' ) ) {
			$accent_color = '#10B981';
		} elseif ( false !== strpos( $prompt, 'orange' ) || false !== strpos( $prompt, 'amber' ) ) {
			$accent_color = '#F59E0B';
		} elseif ( false !== strpos( $prompt, 'red' ) || false !== strpos( $prompt, 'rose' ) ) {
			$accent_color = '#EF4444';
		}

		if ( $is_dark ) {
			$colors = array(
				'background' => '#0F172A', // Deep slate dark
				'surface'    => '#1E293B',
				'elevated'   => '#334155',
				'text'       => '#F8FAFC',
				'muted'      => '#94A3B8',
				'primary'    => '#FFFFFF',
				'accent'     => $accent_color,
				'border'     => '#334155',
			);
		} else {
			$colors = array(
				'background' => '#FFFFFF',
				'surface'    => '#F8FAFC',
				'elevated'   => '#F1F5F9',
				'text'       => '#0F172A',
				'muted'      => '#64748B',
				'primary'    => '#0F172A',
				'accent'     => $accent_color,
				'border'     => '#E2E8F0',
			);
		}

		return array(
			'is_dark'       => $is_dark,
			'colors'        => $colors,
			'font_family'   => array(
				'heading' => 'Plus Jakarta Sans, system-ui, -apple-system, sans-serif',
				'body'    => 'Inter, system-ui, -apple-system, sans-serif',
			),
			'layout'        => array(
				'content_size' => '840px',
				'wide_size'    => '1240px',
			),
			'border_radius' => array(
				'sm' => '6px',
				'md' => '12px',
				'lg' => '20px',
				'full' => '9999px',
			),
		);
	}

	/**
	 * Plan page hierarchy and section breakdown.
	 */
	private function plan_pages( $prompt, $niche ) {
		$home_sections = array(
			array(
				'id'          => 'hero',
				'pattern'     => 'hero',
				'title'       => 'Animated Premium Hero',
				'description' => 'Compelling value proposition with dual call-to-actions, social proof badges, and dynamic visual graphics.',
			),
			array(
				'id'          => 'services',
				'pattern'     => 'services',
				'title'       => 'Core Capabilities & Services Grid',
				'description' => 'Interactive service cards showcasing specialty solutions, features, and direct inquiry links.',
			),
			array(
				'id'          => 'portfolio',
				'pattern'     => 'portfolio',
				'title'       => 'Case Studies & Featured Works',
				'description' => 'High-impact visual showcase highlighting recent achievements, key metrics, and client deliverables.',
			),
			array(
				'id'          => 'testimonials',
				'pattern'     => 'testimonials',
				'title'       => 'Social Proof & Client Testimonials',
				'description' => 'Verified customer endorsements, client logos, review star ratings, and measurable satisfaction metrics.',
			),
			array(
				'id'          => 'pricing',
				'pattern'     => 'pricing',
				'title'       => 'Transparent Pricing Tiers',
				'description' => 'Three-column pricing comparison with recommended package badges, feature checklists, and signup buttons.',
			),
			array(
				'id'          => 'faq',
				'pattern'     => 'faq',
				'title'       => 'Frequently Asked Questions',
				'description' => 'Interactive FAQ accordion addressing common inquiries and onboarding questions.',
			),
			array(
				'id'          => 'cta',
				'pattern'     => 'cta',
				'title'       => 'Final Action Conversion Banner',
				'description' => 'High-contrast conversion driver encouraging visitors to schedule a strategy call.',
			),
			array(
				'id'          => 'contact',
				'pattern'     => 'contact',
				'title'       => 'Direct Consultation Form',
				'description' => 'Clean contact form with company coordinates, direct email, phone, and office details.',
			),
		);

		return array(
			array(
				'slug'        => 'home',
				'title'       => 'Home',
				'is_front'    => true,
				'description' => 'Main landing page featuring the complete core experience.',
				'sections'    => $home_sections,
			),
			array(
				'slug'        => 'about',
				'title'       => 'About Us',
				'is_front'    => false,
				'description' => 'Company narrative, core values, mission, and team profile highlights.',
				'sections'    => array(
					array( 'id' => 'about_hero', 'pattern' => 'about-hero', 'title' => 'Our Story & Purpose' ),
					array( 'id' => 'team', 'pattern' => 'team', 'title' => 'Leadership Team' ),
					array( 'id' => 'cta', 'pattern' => 'cta', 'title' => 'Partner With Us' ),
				),
			),
			array(
				'slug'        => 'services',
				'title'       => 'Services',
				'is_front'    => false,
				'description' => 'Detailed breakdown of all client offerings and engagement models.',
				'sections'    => array(
					array( 'id' => 'services_hero', 'pattern' => 'services-hero', 'title' => 'Tailored Capabilities' ),
					array( 'id' => 'services', 'pattern' => 'services', 'title' => 'Detailed Capabilities' ),
					array( 'id' => 'pricing', 'pattern' => 'pricing', 'title' => 'Engagement Plans' ),
				),
			),
			array(
				'slug'        => 'contact',
				'title'       => 'Contact',
				'is_front'    => false,
				'description' => 'Consultation inquiry, inquiry form, and booking information.',
				'sections'    => array(
					array( 'id' => 'contact_hero', 'pattern' => 'contact-hero', 'title' => 'Start a Conversation' ),
					array( 'id' => 'contact', 'pattern' => 'contact', 'title' => 'Direct Consultation Form' ),
					array( 'id' => 'faq', 'pattern' => 'faq', 'title' => 'Booking FAQ' ),
				),
			),
		);
	}

	/**
	 * Generate attractive theme title from prompt.
	 */
	private function generate_theme_title( $prompt, $niche ) {
		// Clean string.
		$words = explode( ' ', ucwords( preg_replace( '/[^a-zA-Z0-9 ]/', '', $prompt ) ) );
		$meaningful = array();
		$stop_words = array( 'Create', 'A', 'An', 'The', 'For', 'With', 'And', 'In', 'Of', 'To', 'Modern', 'Website', 'Theme', 'Make', 'Add' );

		foreach ( $words as $w ) {
			if ( ! in_array( $w, $stop_words, true ) && strlen( $w ) > 2 ) {
				$meaningful[] = $w;
			}
		}

		if ( ! empty( $meaningful ) ) {
			return implode( ' ', array_slice( $meaningful, 0, 3 ) ) . ' Theme';
		}

		return $niche['name'] . ' Pro';
	}

	/**
	 * Static helper to create a structured plan from prompt.
	 *
	 * @param string $prompt
	 * @param array  $options
	 * @return array
	 */
	public static function generate_plan( $prompt, $options = array() ) {
		$instance = new self();
		$plan = $instance->create_plan( $prompt );

		// Convenient top-level aliases
		$plan['site_name']  = $plan['theme_name'];
		$plan['raw_prompt'] = $prompt;
		$plan['palette']    = $plan['design_system']['colors'];
		$plan['site_map']   = $plan['pages'];

		// Patterns list for UI
		$patterns = array();
		if ( ! empty( $plan['pages'][0]['sections'] ) ) {
			foreach ( $plan['pages'][0]['sections'] as $sec ) {
				$patterns[] = array(
					'slug'        => $sec['pattern'],
					'name'        => $sec['title'],
					'description' => $sec['description'],
				);
			}
		}
		$plan['patterns'] = $patterns;

		return $plan;
	}
}

// Global class alias for cross-compatibility
if ( ! class_exists( 'AISA_Planner' ) ) {
	class_alias( 'AISiteArchitect\Planner', 'AISA_Planner' );
}
