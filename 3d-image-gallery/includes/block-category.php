<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Group the block in its own inserter category instead of the shared "widgets" one.
add_filter( 'block_categories_all', function ( $categories ) {
	foreach ( $categories as $category ) {
		if ( isset( $category['slug'] ) && 'imagegalleryblocks' === $category['slug'] ) {
			return $categories;
		}
	}
	array_unshift( $categories, [
		'slug'  => 'imagegalleryblocks',
		'title' => __( 'Image Gallery', 'image-gallery' ),
		'icon'  => 'categories-icon dashicons dashicons-format-gallery',
	] );
	return $categories;
} );
