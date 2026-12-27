<?php
/**
 * 概念採集室 | Arkhe child
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
    $path = get_stylesheet_directory() . '/style.css';
    if ( ! is_readable( $path ) ) {
        return;
    }

    $url = get_stylesheet_uri();
    $styles = wp_styles();
    foreach ( $styles->queue as $handle ) {
        if ( isset( $styles->registered[ $handle ] ) && $url === $styles->registered[ $handle ]->src ) {
            return;
        }
    }

    wp_enqueue_style( 'gainen-child-style', $url, array(), (string) filemtime( $path ) );
}, 100 );
