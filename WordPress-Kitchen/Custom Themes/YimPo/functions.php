<?php

defined( 'ABSPATH' ) || exit;

function yimpo_enqueue_styles() {
	wp_enqueue_style( 'yimpo-style', get_stylesheet_uri(), array( 'ipsum-style' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'yimpo_enqueue_styles', 20 );

function yimpo_register_editor_styles() {
	// The block editor resolves Ipsum's style.css to the child stylesheet.
	add_editor_style( 'style.min.css' );
}
add_action( 'after_setup_theme', 'yimpo_register_editor_styles', 9 );

function yimpo_filter_classic_editor_styles( $styles ) {
	// TinyMCE already loads both themes' style.css files.
	return array_values( array_diff( $styles, array( get_parent_theme_file_uri( 'style.min.css' ) ) ) );
}
add_filter( 'editor_stylesheets', 'yimpo_filter_classic_editor_styles' );

add_filter( 'big_image_size_threshold', '__return_false' );

function yimpo_use_bootcdn_emoji( $url ) {
	// Keep the core URL when WordPress changes the emoji version or another filter sets a URL.
	$urls = array(
		'https://s.w.org/images/core/emoji/17.0.2/72x72/' => 'https://cdn.bootcdn.net/ajax/libs/twemoji/17.0.2/72x72/',
		'https://s.w.org/images/core/emoji/17.0.2/svg/'   => 'https://cdn.bootcdn.net/ajax/libs/twemoji/17.0.2/svg/',
	);

	return $urls[ $url ] ?? $url;
}
add_filter( 'emoji_url', 'yimpo_use_bootcdn_emoji' );
add_filter( 'emoji_svg_url', 'yimpo_use_bootcdn_emoji' );

function yimpo_enqueue_svg_emoji() {
	// Use the core loader on releases whose emoji settings this module has not been checked against.
	if ( is_embed() || ! preg_match( '/^7\.2(?:\.\d+)?$/', get_bloginfo( 'version' ) ) ) {
		return;
	}

	if ( ! remove_action( 'wp_head', 'print_emoji_detection_script', 7 ) ) {
		return;
	}

	wp_enqueue_script_module(
		'yimpo-emoji-svg',
		get_theme_file_uri( 'js/wp-emoji-loader.tosvg.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'yimpo_enqueue_svg_emoji' );

function yimpo_svg_emoji_data( $data ) {
	$version = get_bloginfo( 'version' );
	$scripts = SCRIPT_DEBUG
		? array( 'twemoji' => 'twemoji.js', 'wpemoji' => 'wp-emoji.js' )
		: array( 'concatemoji' => 'wp-emoji-release.min.js' );
	$urls = array();

	foreach ( $scripts as $handle => $file ) {
		$url = apply_filters( 'script_loader_src', includes_url( "js/$file?ver=$version" ), $handle );
		if ( ! $url ) {
			return $data;
		}
		$urls[] = $url;
	}

	$data['settings'] = array(
		'baseUrl' => apply_filters( 'emoji_url', 'https://s.w.org/images/core/emoji/17.0.2/72x72/' ),
		'ext'     => apply_filters( 'emoji_ext', '.png' ),
		'svgUrl'  => apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/17.0.2/svg/' ),
		'svgExt'  => apply_filters( 'emoji_svg_ext', '.svg' ),
	);
	$data['scripts'] = $urls;
	return $data;
}
add_filter( 'script_module_data_yimpo-emoji-svg', 'yimpo_svg_emoji_data' );
