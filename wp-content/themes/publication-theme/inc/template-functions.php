<?php
/**
 * Functions which enhance the theme by hooking into WordPress.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'publication_theme_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function publication_theme_posted_on() {
		$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated screen-reader-text" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		echo '<span class="posted-on">' . $time_string . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'publication_theme_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 *
	 * @param bool $show_avatar Whether to display the author's avatar.
	 */
	function publication_theme_posted_by( $show_avatar = false ) {
		$author_id   = get_the_author_meta( 'ID' );
		$author_name = get_the_author();
		$author_url  = get_author_posts_url( $author_id );

		echo '<span class="byline">';
		if ( $show_avatar ) {
			echo '<span class="author-avatar">' . get_avatar( $author_id, 40, '', esc_attr( $author_name ) ) . '</span>';
		}
		echo '<span class="author vcard"><a class="url fn n" href="' . esc_url( $author_url ) . '" rel="author">' . esc_html( $author_name ) . '</a></span>';
		echo '</span>';
	}
endif;

if ( ! function_exists( 'publication_theme_reading_time' ) ) :
	/**
	 * Calculates estimated reading time for a given post.
	 *
	 * @param int $post_id Post ID.
	 * @return string Estimated reading time string.
	 */
	function publication_theme_reading_time( $post_id = 0 ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return '';
		}

		$words_per_minute = 200;
		$content          = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		$word_count       = str_word_count( $content );
		$minutes          = ceil( $word_count / $words_per_minute );

		if ( $minutes <= 1 ) {
			/* translators: %d: estimated minutes */
			return sprintf( esc_html__( '%d min read', 'publication-theme' ), 1 );
		}

		/* translators: %d: estimated minutes */
		return sprintf( esc_html__( '%d min read', 'publication-theme' ), $minutes );
	}
endif;

if ( ! function_exists( 'publication_theme_category_badge' ) ) :
	/**
	 * Displays the primary or first category badge for a post.
	 *
	 * @param int $post_id Post ID.
	 * @param int $limit Maximum number of categories to display.
	 */
	function publication_theme_category_badge( $post_id = 0, $limit = 1 ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}

		$categories = get_the_category( $post_id );
		if ( empty( $categories ) ) {
			return;
		}

		echo '<div class="post-categories-badges" aria-label="' . esc_attr__( 'Categories', 'publication-theme' ) . '">';
		$count = 0;
		foreach ( $categories as $category ) {
			if ( $count >= $limit ) {
				break;
			}
			$category_link = get_category_link( $category->term_id );
			echo '<a href="' . esc_url( $category_link ) . '" class="category-badge category-' . esc_attr( $category->slug ) . '">' . esc_html( $category->name ) . '</a>';
			$count++;
		}
		echo '</div>';
	}
endif;

if ( ! function_exists( 'publication_theme_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail with semantic markup and responsive sizing.
	 *
	 * @param string $size Image size.
	 * @param string $extra_classes Additional CSS classes.
	 */
	function publication_theme_post_thumbnail( $size = 'publication-card', $extra_classes = '' ) {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		$class_string = trim( 'post-thumbnail-wrapper ' . $extra_classes );
		?>
		<div class="<?php echo esc_attr( $class_string ); ?>">
			<?php if ( is_singular() ) : ?>
				<figure class="featured-media">
					<?php
					the_post_thumbnail(
						$size,
						array(
							'class'   => 'featured-image',
							'loading' => 'eager',
							'alt'     => the_title_attribute( array( 'echo' => false ) ),
						)
					);
					$caption = get_the_post_thumbnail_caption();
					if ( $caption ) :
						?>
						<figcaption class="wp-caption-text"><?php echo esc_html( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php else : ?>
				<a class="post-thumbnail-link" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
					<?php
					the_post_thumbnail(
						$size,
						array(
							'class'   => 'post-thumbnail-image',
							'loading' => 'lazy',
							'alt'     => the_title_attribute( array( 'echo' => false ) ),
						)
					);
					?>
				</a>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'publication_theme_pagination' ) ) :
	/**
	 * Accessible numeric pagination.
	 */
	function publication_theme_pagination() {
		the_posts_pagination(
			array(
				'mid_size'           => 2,
				'prev_text'          => sprintf(
					'<span class="pagination-arrow" aria-hidden="true">&larr;</span> <span class="pagination-label">%s</span>',
					esc_html__( 'Previous', 'publication-theme' )
				),
				'next_text'          => sprintf(
					'<span class="pagination-label">%s</span> <span class="pagination-arrow" aria-hidden="true">&rarr;</span>',
					esc_html__( 'Next', 'publication-theme' )
				),
				'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'publication-theme' ) . ' </span>',
				'aria_label'         => esc_html__( 'Posts pagination', 'publication-theme' ),
			)
		);
	}
endif;

if ( ! function_exists( 'publication_theme_category_menu_fallback' ) ) :
	/**
	 * Dynamic menu fallback grouping categories into clean dropdowns.
	 * Prevents all categories from cluttering the main header horizontally.
	 *
	 * @param array $args wp_nav_menu arguments.
	 */
	function publication_theme_category_menu_fallback( $args ) {
		$categories = get_categories(
			array(
				'orderby'    => 'name',
				'order'      => 'ASC',
				'hide_empty' => false,
			)
		);

		$menu_class = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'nav-menu';
		$menu_id    = ! empty( $args['menu_id'] ) ? $args['menu_id'] : 'primary-menu';
		$is_home    = is_front_page() || is_home();

		// Index categories by slug
		$cats_by_slug = array();
		foreach ( $categories as $cat ) {
			$cats_by_slug[ $cat->slug ] = $cat;
		}

		// Define category groupings
		$news_slugs = array( 'india', 'world', 'politics', 'guest-news' );
		$tech_slugs = array( 'gadgets', 'gaming', 'mobile-comparisons' );
		$top_beats  = array( 'business', 'sports' );
		$used_slugs = array_merge( array( 'news', 'tech' ), $news_slugs, $tech_slugs, $top_beats );

		// Remaining categories go into "More"
		$other_cats = array();
		foreach ( $cats_by_slug as $slug => $cat ) {
			if ( ! in_array( $slug, $used_slugs, true ) ) {
				$other_cats[] = $cat;
			}
		}

		$chevron_svg = '<svg class="dropdown-caret-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>';

		echo '<ul id="' . esc_attr( $menu_id ) . '" class="' . esc_attr( $menu_class ) . ' fallback-category-menu">';
		echo '<li class="menu-item' . ( $is_home ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'publication-theme' ) . '</a></li>';

		// 1. News Beat with Dropdown
		if ( isset( $cats_by_slug['news'] ) ) {
			$news_cat      = $cats_by_slug['news'];
			$news_children = array();
			foreach ( $news_slugs as $n_slug ) {
				if ( isset( $cats_by_slug[ $n_slug ] ) ) {
					$news_children[] = $cats_by_slug[ $n_slug ];
				}
			}
			$has_sub        = ! empty( $news_children );
			$is_curr_news   = is_category( $news_cat->term_id );
			$news_item_class = 'menu-item menu-item-category' . ( $has_sub ? ' menu-item-has-children' : '' ) . ( $is_curr_news ? ' current-menu-item' : '' );

			echo '<li class="' . esc_attr( $news_item_class ) . '">';
			echo '<a href="' . esc_url( get_category_link( $news_cat->term_id ) ) . '">' . esc_html( $news_cat->name );
			if ( $has_sub ) {
				echo ' <span class="dropdown-indicator desktop-only" aria-hidden="true">' . $chevron_svg . '</span>';
			}
			echo '</a>';
			if ( $has_sub ) {
				echo '<button type="button" class="sub-menu-toggle mobile-only" aria-expanded="false" aria-label="' . esc_attr__( 'Toggle News submenu', 'publication-theme' ) . '">' . $chevron_svg . '</button>';
				echo '<ul class="sub-menu">';
				foreach ( $news_children as $child_cat ) {
					$is_child_curr = is_category( $child_cat->term_id );
					echo '<li class="menu-item' . ( $is_child_curr ? ' current-menu-item' : '' ) . '">';
					echo '<a href="' . esc_url( get_category_link( $child_cat->term_id ) ) . '">' . esc_html( $child_cat->name ) . '</a>';
					echo '</li>';
				}
				echo '</ul>';
			}
			echo '</li>';
		}

		// 2. Tech Beat with Dropdown
		if ( isset( $cats_by_slug['tech'] ) ) {
			$tech_cat      = $cats_by_slug['tech'];
			$tech_children = array();
			foreach ( $tech_slugs as $t_slug ) {
				if ( isset( $cats_by_slug[ $t_slug ] ) ) {
					$tech_children[] = $cats_by_slug[ $t_slug ];
				}
			}
			$has_tech_sub   = ! empty( $tech_children );
			$is_curr_tech   = is_category( $tech_cat->term_id );
			$tech_item_class = 'menu-item menu-item-category' . ( $has_tech_sub ? ' menu-item-has-children' : '' ) . ( $is_curr_tech ? ' current-menu-item' : '' );

			echo '<li class="' . esc_attr( $tech_item_class ) . '">';
			echo '<a href="' . esc_url( get_category_link( $tech_cat->term_id ) ) . '">' . esc_html( $tech_cat->name );
			if ( $has_tech_sub ) {
				echo ' <span class="dropdown-indicator desktop-only" aria-hidden="true">' . $chevron_svg . '</span>';
			}
			echo '</a>';
			if ( $has_tech_sub ) {
				echo '<button type="button" class="sub-menu-toggle mobile-only" aria-expanded="false" aria-label="' . esc_attr__( 'Toggle Tech submenu', 'publication-theme' ) . '">' . $chevron_svg . '</button>';
				echo '<ul class="sub-menu">';
				foreach ( $tech_children as $child_cat ) {
					$is_child_curr = is_category( $child_cat->term_id );
					echo '<li class="menu-item' . ( $is_child_curr ? ' current-menu-item' : '' ) . '">';
					echo '<a href="' . esc_url( get_category_link( $child_cat->term_id ) ) . '">' . esc_html( $child_cat->name ) . '</a>';
					echo '</li>';
				}
				echo '</ul>';
			}
			echo '</li>';
		}

		// 3. Business
		if ( isset( $cats_by_slug['business'] ) ) {
			$b_cat   = $cats_by_slug['business'];
			$is_curr = is_category( $b_cat->term_id );
			echo '<li class="menu-item menu-item-category' . ( $is_curr ? ' current-menu-item' : '' ) . '">';
			echo '<a href="' . esc_url( get_category_link( $b_cat->term_id ) ) . '">' . esc_html( $b_cat->name ) . '</a>';
			echo '</li>';
		}

		// 4. Sports
		if ( isset( $cats_by_slug['sports'] ) ) {
			$s_cat   = $cats_by_slug['sports'];
			$is_curr = is_category( $s_cat->term_id );
			echo '<li class="menu-item menu-item-category' . ( $is_curr ? ' current-menu-item' : '' ) . '">';
			echo '<a href="' . esc_url( get_category_link( $s_cat->term_id ) ) . '">' . esc_html( $s_cat->name ) . '</a>';
			echo '</li>';
		}

		// 5. "More" Dropdown for remaining categories
		if ( ! empty( $other_cats ) ) {
			echo '<li class="menu-item menu-item-has-children menu-item-more-categories">';
			echo '<a href="#" role="button" aria-expanded="false">' . esc_html__( 'More', 'publication-theme' ) . ' <span class="dropdown-indicator desktop-only" aria-hidden="true">' . $chevron_svg . '</span></a>';
			echo '<button type="button" class="sub-menu-toggle mobile-only" aria-expanded="false" aria-label="' . esc_attr__( 'Toggle More submenu', 'publication-theme' ) . '">' . $chevron_svg . '</button>';
			echo '<ul class="sub-menu">';
			foreach ( $other_cats as $child_cat ) {
				$is_child_curr = is_category( $child_cat->term_id );
				echo '<li class="menu-item' . ( $is_child_curr ? ' current-menu-item' : '' ) . '">';
				echo '<a href="' . esc_url( get_category_link( $child_cat->term_id ) ) . '">' . esc_html( $child_cat->name ) . '</a>';
				echo '</li>';
			}
			echo '</ul>';
			echo '</li>';
		}

		// Contact Us page link if available
		$contact_page = get_page_by_path( 'contact' );
		if ( $contact_page ) {
			$is_contact = is_page( $contact_page->ID );
			echo '<li class="menu-item' . ( $is_contact ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( get_permalink( $contact_page->ID ) ) . '">' . esc_html__( 'Contact Us', 'publication-theme' ) . '</a></li>';
		}

		echo '</ul>';
	}
endif;

/**
 * Add dropdown caret indicator and accessible mobile toggle button to wp_nav_menu items with children.
 *
 * @param string   $item_output The menu item's starting HTML output.
 * @param WP_Post  $item        Menu item data object.
 * @param int      $depth       Depth of menu item.
 * @param stdClass $args        An object of wp_nav_menu() arguments.
 * @return string Modified menu item output.
 */
function publication_theme_nav_menu_dropdown_toggle( $item_output, $item, $depth, $args ) {
	if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$chevron_icon = '<svg class="dropdown-caret-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>';

		$indicator  = ' <span class="dropdown-indicator desktop-only" aria-hidden="true">' . $chevron_icon . '</span>';
		$toggle_btn = '<button type="button" class="sub-menu-toggle mobile-only" aria-expanded="false" aria-label="' . esc_attr( sprintf( __( 'Toggle %s submenu', 'publication-theme' ), $item->title ) ) . '">' . $chevron_icon . '</button>';

		// Inject desktop indicator before closing </a> and mobile toggle button after </a>
		$item_output = preg_replace( '/(<\/a>)/i', $indicator . '$1' . $toggle_btn, $item_output, 1 );
	}
	return $item_output;
}
add_filter( 'walker_nav_menu_start_el', 'publication_theme_nav_menu_dropdown_toggle', 10, 4 );

/**
 * Add aria attributes to menu links with submenus for screen reader accessibility.
 *
 * @param array    $atts  The HTML attributes applied to the menu item's <a> tag.
 * @param WP_Post  $item  The current menu item.
 * @param stdClass $args  An object of wp_nav_menu() arguments.
 * @param int      $depth Depth of menu item.
 * @return array Modified attributes.
 */
function publication_theme_nav_menu_link_attributes( $atts, $item, $args, $depth ) {
	if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$atts['aria-haspopup'] = 'true';
		$atts['aria-expanded'] = 'false';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'publication_theme_nav_menu_link_attributes', 10, 4 );


