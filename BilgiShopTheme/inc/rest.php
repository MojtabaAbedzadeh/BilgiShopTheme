<?php
/** Public, read-only product data for live search and saved product lists. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function bilgishoptheme_register_rest_routes() {
	if ( ! class_exists( 'WooCommerce' ) ) { return; }
	register_rest_route(
		'bilgishoptheme/v1',
		'/products/search',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'bilgishoptheme_rest_search_products',
			'permission_callback' => '__return_true',
			'args'                => array( 'q' => array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ) ),
		)
	);
	register_rest_route(
		'bilgishoptheme/v1',
		'/products',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'bilgishoptheme_rest_get_products',
			'permission_callback' => '__return_true',
			'args'                => array( 'ids' => array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ) ),
		)
	);
}
add_action( 'rest_api_init', 'bilgishoptheme_register_rest_routes' );

function bilgishoptheme_product_to_rest_item( $product ) {
	$image_id = $product->get_image_id();
	return array(
		'id'        => $product->get_id(),
		'name'      => wp_strip_all_tags( $product->get_name() ),
		'url'       => esc_url_raw( $product->get_permalink() ),
		'image'     => $image_id ? esc_url_raw( wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) ) : '',
		'price'     => wp_kses_post( $product->get_price_html() ),
		'availability' => $product->is_in_stock() ? esc_html__( 'موجود', 'bilgishoptheme' ) : esc_html__( 'ناموجود', 'bilgishoptheme' ),
	);
}

function bilgishoptheme_rest_search_products( WP_REST_Request $request ) {
	$query = trim( (string) $request->get_param( 'q' ) );
	if ( function_exists( 'mb_strlen' ) ? mb_strlen( $query ) < 2 : strlen( $query ) < 2 ) { return array(); }
	$products = wc_get_products( array( 'status' => 'publish', 'limit' => 6, 's' => $query, 'orderby' => 'relevance', 'order' => 'ASC' ) );
	$results = array();
	foreach ( $products as $product ) {
		if ( $product->is_visible() ) { $results[] = bilgishoptheme_product_to_rest_item( $product ); }
	}
	return rest_ensure_response( $results );
}

function bilgishoptheme_rest_get_products( WP_REST_Request $request ) {
	$ids = array_slice( array_values( array_unique( array_filter( array_map( 'absint', explode( ',', (string) $request->get_param( 'ids' ) ) ) ) ) ), 0, 50 );
	if ( empty( $ids ) ) { return array(); }
	$products = wc_get_products( array( 'status' => 'publish', 'include' => $ids, 'limit' => count( $ids ), 'orderby' => 'include' ) );
	$results = array();
	foreach ( $products as $product ) {
		if ( $product->is_visible() ) { $results[] = bilgishoptheme_product_to_rest_item( $product ); }
	}
	return rest_ensure_response( $results );
}
