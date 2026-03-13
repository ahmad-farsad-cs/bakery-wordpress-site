<?php
/**
 * Plugin Name: HCB Core
 * Description: Companion plugin for the HCB Bakery Pro theme. Registers bakery-specific content and helper shortcodes.
 * Version: 1.0.0
 * Author: OpenAI
 */

if (!defined('ABSPATH')) {
    exit;
}

function hcb_core_register_post_types() {
    register_post_type('hcb_testimonial', [
        'label' => 'Testimonials',
        'public' => true,
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-format-quote',
    ]);
}
add_action('init', 'hcb_core_register_post_types');

function hcb_core_bakery_hours_shortcode() {
    return '<div class="card card-body"><h3>Bakery Hours</h3><p>Mon–Sat: 7:00 AM – 6:00 PM<br>Sun: Closed</p></div>';
}
add_shortcode('hcb_hours', 'hcb_core_bakery_hours_shortcode');
