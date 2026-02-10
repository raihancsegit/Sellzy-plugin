<?php

/**
 * Plugin Name: Sellzy Elementor
 * Description: Sellzy custom Elementor widgets
 * Version: 1.0.0
 * Author: Sellzy
 */

if (! defined('ABSPATH')) exit;

define('SELLZY_EL_PATH', plugin_dir_path(__FILE__));
define('SELLZY_EL_URL', plugin_dir_url(__FILE__));

add_action('elementor/widgets/register', function ($widgets_manager) {
    require_once SELLZY_EL_PATH . 'widgets/hero/hero.php';
    $widgets_manager->register(new \Sellzy\Elementor\Widgets\Hero());
});

add_action('wp_enqueue_scripts', function () {
    wp_register_style(
        'sellzy-hero',
        SELLZY_EL_URL . 'assets/css/hero.css',
        [],
        '1.0.0'
    );

    wp_register_script(
        'sellzy-hero',
        SELLZY_EL_URL . 'assets/js/hero.js',
        ['jquery'],
        '1.0.0',
        true
    );
});
