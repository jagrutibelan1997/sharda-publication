<?php
/**
 * High-performance Cache Layer for WordPress VIP Environments.
 *
 * Implements transient and object cache strategies to eliminate slow database
 * operations on high-traffic editorial endpoints (trending, related, category lists).
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve cached trending post IDs.
 *
 * @param int $limit Number of trending posts to retrieve.
 * @return array Array of post IDs.
 */
function publication_theme_get_trending_post_ids( $limit = 5 ) {
	$cache_key = 'pub_theme_trending_ids_' . (int) $limit;
	$post_ids  = get_transient( $cache_key );

	if ( false === $post_ids || ! is_array( $post_ids ) ) {
		$query = new WP_Query(
			array(
				'posts_per_page'         => (int) $limit,
				'post_status'            => 'publish',
				'orderby'                => 'comment_count date',
				'order'                  => 'DESC',
				'ignore_sticky_posts'    => 1,
				'no_found_rows'          => true,
				'fields'                 => 'ids',
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		$post_ids = ! empty( $query->posts ) ? $query->posts : array();
		// Cache for 15 minutes in object cache/transient.
		set_transient( $cache_key, $post_ids, 15 * MINUTE_IN_SECONDS );
	}

	return $post_ids;
}

/**
 * Retrieve cached related post IDs for a given post.
 *
 * @param int   $post_id Post ID.
 * @param int   $limit Number of related posts.
 * @return array Array of related post IDs.
 */
function publication_theme_get_related_post_ids( $post_id, $limit = 6 ) {
	$post_id   = (int) $post_id;
	$cache_key = 'pub_theme_related_ids_' . $post_id . '_' . (int) $limit;
	$post_ids  = get_transient( $cache_key );

	if ( false === $post_ids || ! is_array( $post_ids ) ) {
		$categories = get_the_category( $post_id );
		if ( empty( $categories ) ) {
			return array();
		}

		$category_ids = wp_list_pluck( $categories, 'term_id' );

		// Query posts in same categories excluding current post.
		$rel_query = new WP_Query(
			array(
				'category__in'           => $category_ids,
				'post__not_in'           => array( $post_id ),
				'posts_per_page'         => (int) $limit,
				'post_status'            => 'publish',
				'orderby'                => 'date',
				'order'                  => 'DESC',
				'ignore_sticky_posts'    => 1,
				'no_found_rows'          => true,
				'fields'                 => 'ids',
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		$post_ids = ! empty( $rel_query->posts ) ? $rel_query->posts : array();

		// Backfill if fewer than needed.
		if ( count( $post_ids ) < $limit ) {
			$needed      = $limit - count( $post_ids );
			$exclude_ids = array_merge( array( $post_id ), $post_ids );

			$backfill_query = new WP_Query(
				array(
					'post__not_in'           => $exclude_ids,
					'posts_per_page'         => $needed,
					'post_status'            => 'publish',
					'orderby'                => 'date',
					'order'                  => 'DESC',
					'ignore_sticky_posts'    => 1,
					'no_found_rows'          => true,
					'fields'                 => 'ids',
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			);

			if ( ! empty( $backfill_query->posts ) ) {
				$post_ids = array_merge( $post_ids, $backfill_query->posts );
			}
		}

		// Cache related IDs for 1 hour.
		set_transient( $cache_key, $post_ids, HOUR_IN_SECONDS );
	}

	return $post_ids;
}

/**
 * Flush theme transient caches on editorial changes.
 *
 * @param int $post_id Post ID.
 */
function publication_theme_flush_post_caches( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	delete_transient( 'pub_theme_trending_ids_5' );
	delete_transient( 'pub_theme_trending_ids_10' );

	if ( $post_id ) {
		delete_transient( 'pub_theme_related_ids_' . (int) $post_id . '_6' );
	}
}
add_action( 'save_post', 'publication_theme_flush_post_caches' );
add_action( 'deleted_post', 'publication_theme_flush_post_caches' );
add_action( 'comment_post', function () {
	delete_transient( 'pub_theme_trending_ids_5' );
} );
add_action( 'wp_set_comment_status', function () {
	delete_transient( 'pub_theme_trending_ids_5' );
} );
