<?php
/**
 * WordPress breadcrumb trail builder.
 *
 * @package ProPressBlocks
 */

namespace ProSolutions\ProPress\Blocks\Support;

defined( 'ABSPATH' ) || exit;

final class BreadcrumbTrail {
	/**
	 * Build breadcrumb items for the current request.
	 *
	 * @param string $home_label Home item label.
	 * @return array<int,array{label:string,url:string}>
	 */
	public function items( $home_label ) {
		if ( is_front_page() ) {
			return array();
		}

		$items = array(
			array(
				'label' => $home_label,
				'url'   => home_url( '/' ),
			),
		);

		if ( is_home() ) {
			$posts_page = (int) get_option( 'page_for_posts' );
			$items[]    = array(
				'label' => $posts_page ? get_the_title( $posts_page ) : __( 'Blog', 'propress-blocks' ),
				'url'   => '',
			);
			return $items;
		}

		if ( is_singular() ) {
			$post = get_queried_object();
			if ( ! $post instanceof \WP_Post ) {
				return $items;
			}

			if ( 'post' === $post->post_type ) {
				$posts_page = (int) get_option( 'page_for_posts' );
				if ( $posts_page ) {
					$items[] = array( 'label' => get_the_title( $posts_page ), 'url' => get_permalink( $posts_page ) );
				}
				$categories = get_the_category( $post->ID );
				if ( ! empty( $categories ) ) {
					$category = $categories[0];
					$items[]  = array( 'label' => $category->name, 'url' => get_category_link( $category ) );
				}
			} elseif ( 'page' !== $post->post_type ) {
				$type = get_post_type_object( $post->post_type );
				if ( $type && $type->has_archive ) {
					$items[] = array( 'label' => $type->labels->name, 'url' => get_post_type_archive_link( $post->post_type ) );
				}
			}

			$ancestors = array_reverse( get_post_ancestors( $post ) );
			foreach ( $ancestors as $ancestor_id ) {
				$items[] = array( 'label' => get_the_title( $ancestor_id ), 'url' => get_permalink( $ancestor_id ) );
			}
			$items[] = array( 'label' => get_the_title( $post ), 'url' => '' );
			return $items;
		}

		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term instanceof \WP_Term ) {
				$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, $term->taxonomy );
					if ( $ancestor instanceof \WP_Term ) {
						$items[] = array( 'label' => $ancestor->name, 'url' => get_term_link( $ancestor ) );
					}
				}
				$items[] = array( 'label' => $term->name, 'url' => '' );
			}
			return $items;
		}

		if ( is_post_type_archive() ) {
			$items[] = array( 'label' => post_type_archive_title( '', false ), 'url' => '' );
			return $items;
		}

		if ( is_search() ) {
			$items[] = array( 'label' => sprintf( __( 'Search: %s', 'propress-blocks' ), get_search_query() ), 'url' => '' );
			return $items;
		}

		if ( is_404() ) {
			$items[] = array( 'label' => __( 'Page not found', 'propress-blocks' ), 'url' => '' );
			return $items;
		}

		if ( is_date() ) {
			$items[] = array( 'label' => get_the_archive_title(), 'url' => '' );
			return $items;
		}

		$items[] = array( 'label' => wp_get_document_title(), 'url' => '' );
		return $items;
	}
}
