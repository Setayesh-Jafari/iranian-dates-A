<?php
/**
 * Farvand Export theme bootstrap.
 *
 * Business content and request handling live in the companion Farvand Site Core
 * plugin so they survive a theme change.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'FARVAND_THEME_VERSION', '0.1.0' );
define( 'FARVAND_THEME_DIR', get_template_directory() );
define( 'FARVAND_THEME_URI', get_template_directory_uri() );

require_once FARVAND_THEME_DIR . '/inc/strings.php';
require_once FARVAND_THEME_DIR . '/inc/helpers.php';

function farvand_theme_setup() {
    load_theme_textdomain( 'farvand', FARVAND_THEME_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 96,
        'width'       => 320,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/editor.css' );

    register_nav_menus( array(
        'primary' => __( 'Primary navigation', 'farvand' ),
        'footer'  => __( 'Footer navigation', 'farvand' ),
    ) );

    add_image_size( 'farvand-product-card', 760, 620, true );
    add_image_size( 'farvand-editorial', 1200, 900, true );
}
add_action( 'after_setup_theme', 'farvand_theme_setup' );

function farvand_enqueue_assets() {
    wp_enqueue_style(
        'farvand-theme',
        FARVAND_THEME_URI . '/assets/css/site.css',
        array(),
        FARVAND_THEME_VERSION
    );

    wp_enqueue_script(
        'farvand-theme',
        FARVAND_THEME_URI . '/assets/js/site.js',
        array(),
        FARVAND_THEME_VERSION,
        true
    );

    $product_names = array();
    if ( function_exists( 'farvand_catalog_source' ) ) {
        foreach ( farvand_catalog_source() as $item ) {
            $product_names[ $item['slug'] ] = 'fa' === farvand_language() ? $item['name_fa'] : $item['name_en'];
        }
    }
    wp_localize_script( 'farvand-theme', 'farvandTheme', array( 'productNames' => $product_names ) );
}
add_action( 'wp_enqueue_scripts', 'farvand_enqueue_assets' );

function farvand_add_body_classes( $classes ) {
    if ( farvand_is_farsi() ) {
        $classes[] = 'is-farsi';
    }
    return $classes;
}
add_filter( 'body_class', 'farvand_add_body_classes' );

function farvand_image_url( $name ) {
    $allowed = array( 'dates-in-crate.webp', 'sorted-date-trays.webp', 'packing-equipment.webp' );
    if ( ! in_array( $name, $allowed, true ) ) {
        return '';
    }
    return FARVAND_THEME_URI . '/assets/images/' . $name;
}

function farvand_product_image( $post_id = 0, $size = 'farvand-product-card' ) {
    $post_id = $post_id ? absint( $post_id ) : get_the_ID();
    if ( $post_id && has_post_thumbnail( $post_id ) ) {
        return get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy' ) );
    }
    return '';
}

function farvand_print_language_switcher() {
    if ( function_exists( 'pll_the_languages' ) ) {
        $items = pll_the_languages( array(
            'show_flags' => 0,
            'show_names' => 1,
            'hide_if_empty' => 0,
            'raw' => 1,
        ) );
        if ( is_array( $items ) && ! empty( $items ) ) {
            echo '<nav class="language-switcher" aria-label="' . esc_attr__( 'Language', 'farvand' ) . '"><ul>';
            foreach ( $items as $item ) {
                if ( empty( $item['url'] ) || empty( $item['name'] ) ) {
                    continue;
                }
                $current = ! empty( $item['current_lang'] );
                echo '<li><a href="' . esc_url( $item['url'] ) . '" lang="' . esc_attr( $item['slug'] ?? '' ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['name'] ) . '</a></li>';
            }
            echo '</ul></nav>';
        }
    }
}
