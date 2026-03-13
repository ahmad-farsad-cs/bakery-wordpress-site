<?php
if (!defined('ABSPATH')) {
    exit;
}

function hcb_enqueue_assets() {
    wp_enqueue_style('hcb-style', get_stylesheet_uri(), [], HCB_THEME_VERSION);
    wp_enqueue_script('hcb-theme', get_template_directory_uri() . '/assets/js/theme.js', [], HCB_THEME_VERSION, true);
}
add_action('wp_enqueue_scripts', 'hcb_enqueue_assets');
