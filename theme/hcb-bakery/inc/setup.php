<?php
if (!defined('ABSPATH')) {
    exit;
}

function hcb_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'hcb-bakery'),
        'footer'  => __('Footer Menu', 'hcb-bakery'),
    ]);
}
add_action('after_setup_theme', 'hcb_theme_setup');

function hcb_register_sidebars() {
    register_sidebar([
        'name'          => __('Shop Sidebar', 'hcb-bakery'),
        'id'            => 'shop-sidebar',
        'before_widget' => '<div class="card card-body shop-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'hcb_register_sidebars');
