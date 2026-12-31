<?php

define( 'WPINC', 'wp-includes' );

class WP_Post {
	public $post_type = 'post';
	public $post_status = 'publish';
}

function get_posts( $args ) {
	if ( 'publish' !== $args['post_status'] ) {
		throw new RuntimeException( 'Expected only published source posts.' );
	}

	$ids = array();
	foreach ( $GLOBALS['wfp_security_test_posts'] as $post_id => $post ) {
		if ( 'publish' === $post->post_status && isset( $GLOBALS['wfp_security_test_meta'][ $post_id ][ $args['meta_key'] ] ) ) {
			$ids[] = $post_id;
		}
	}

	return $ids;
}

function get_post( $post_id ) {
	return $GLOBALS['wfp_security_test_posts'][ $post_id ] ?? null;
}

function get_post_meta( $post_id, $meta_key, $single = false ) {
	return $GLOBALS['wfp_security_test_meta'][ $post_id ][ $meta_key ] ?? array();
}

function maybe_unserialize( $value ) {
	if ( ! is_string( $value ) || ! preg_match( '/^(?:a|O|s|i|d|b):/', $value ) ) {
		return $value;
	}

	return unserialize( $value );
}

function wp_parse_id_list( $ids ) {
	return array_values( array_filter( array_map( 'absint', $ids ) ) );
}

function absint( $value ) {
	return abs( (int) $value );
}

function apply_filters( $hook, $value ) {
	return $value;
}

require dirname( __DIR__ ) . '/includes/util/class-data.php';
require dirname( __DIR__ ) . '/includes/class-top-tracked.php';
