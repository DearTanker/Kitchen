<?php

// 阻止直接访问此文件。
defined( 'ABSPATH' ) || exit;

// 替换 Gravatar 的头像地址为 Cravatar，避免被墙。

if ( ! function_exists( 'get_cravatar_url' ) ) {
    function get_cravatar_url( $url ) {
        $sources = array(
            'www.gravatar.com', '0.gravatar.com', '1.gravatar.com',
            '2.gravatar.com', 'secure.gravatar.com', 'cn.gravatar.com', 'gravatar.com',
        );
        return str_replace( $sources, 'cravatar.com', $url );
    }
    add_filter( 'um_user_avatar_url_filter', 'get_cravatar_url', 1 );
    add_filter( 'bp_gravatar_url', 'get_cravatar_url', 1 );
    add_filter( 'get_avatar_url', 'get_cravatar_url', 1 );
}

// 前端加载子主题样式，并声明其依赖父主题样式。
function yimpo_enqueue_styles() {
	wp_enqueue_style( 'yimpo-style', get_stylesheet_uri(), array( 'ipsum-style' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'yimpo_enqueue_styles', 20 );

// 为区块编辑器补充父主题的压缩样式表。
function yimpo_register_editor_styles() {
	// 区块编辑器会将 Ipsum 的 style.css 解析为子主题样式表。
	add_editor_style( 'style.min.css' );
}
add_action( 'after_setup_theme', 'yimpo_register_editor_styles', 9 );

// 从经典编辑器的样式列表中移除父主题的压缩样式表，避免重复加载。
function yimpo_filter_classic_editor_styles( $styles ) {
	// TinyMCE 已经加载父、子主题的 style.css 文件。
	return array_values( array_diff( $styles, array( get_parent_theme_file_uri( 'style.min.css' ) ) ) );
}
add_filter( 'editor_stylesheets', 'yimpo_filter_classic_editor_styles' );

// 禁用 WordPress 对超大上传图片的自动缩放，保留原始尺寸。
add_filter( 'big_image_size_threshold', '__return_false' );

// 将 WordPress 表情图片的资源地址替换为 BootCDN 上的 Twemoji 资源。
function yimpo_use_bootcdn_emoji( $url ) {
	// 仅替换已知版本的核心地址，其余地址原样返回。
	$urls = array(
		'https://s.w.org/images/core/emoji/17.0.2/72x72/' => 'https://cdn.bootcdn.net/ajax/libs/twemoji/17.0.2/72x72/',
		'https://s.w.org/images/core/emoji/17.0.2/svg/'   => 'https://cdn.bootcdn.net/ajax/libs/twemoji/17.0.2/svg/',
	);

	return $urls[ $url ] ?? $url;
}
add_filter( 'emoji_url', 'yimpo_use_bootcdn_emoji' );
add_filter( 'emoji_svg_url', 'yimpo_use_bootcdn_emoji' );

// 在符合版本条件的前端页面中，使用主题模块将表情转换为 SVG。
function yimpo_enqueue_svg_emoji() {
	// 嵌入页面和 WordPress 7.2 系列之外的版本继续使用核心加载器。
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

// 向 SVG 表情模块提供 WordPress 核心脚本地址和表情资源配置。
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
