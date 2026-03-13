<?php
if (!defined('ABSPATH')) {
    exit;
}

function hcb_register_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_hcb_homepage',
        'title' => 'HCB Homepage Settings',
        'fields' => [
            ['key' => 'field_hcb_hero_eyebrow', 'label' => 'Hero Eyebrow', 'name' => 'hero_eyebrow', 'type' => 'text', 'default_value' => 'Artisan bakery • online ordering • local delivery'],
            ['key' => 'field_hcb_hero_title', 'label' => 'Hero Title', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Commercial bakery storefront built for modern WordPress e-commerce.'],
            ['key' => 'field_hcb_hero_text', 'label' => 'Hero Text', 'name' => 'hero_text', 'type' => 'textarea', 'default_value' => 'Showcase featured pastries, drive online orders, promote seasonal collections, and support a polished brand presentation with WooCommerce and custom templates.'],
            ['key' => 'field_hcb_hero_image', 'label' => 'Hero Image', 'name' => 'hero_image', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_hcb_cta_label', 'label' => 'Primary CTA Label', 'name' => 'primary_cta_label', 'type' => 'text', 'default_value' => 'Order Online'],
            ['key' => 'field_hcb_cta_link', 'label' => 'Primary CTA Link', 'name' => 'primary_cta_link', 'type' => 'url'],
            ['key' => 'field_hcb_cta2_label', 'label' => 'Secondary CTA Label', 'name' => 'secondary_cta_label', 'type' => 'text', 'default_value' => 'Browse Collection'],
            ['key' => 'field_hcb_cta2_link', 'label' => 'Secondary CTA Link', 'name' => 'secondary_cta_link', 'type' => 'url'],
            ['key' => 'field_hcb_usp_1', 'label' => 'USP 1', 'name' => 'usp_1', 'type' => 'text', 'default_value' => 'Same-day local pickup'],
            ['key' => 'field_hcb_usp_2', 'label' => 'USP 2', 'name' => 'usp_2', 'type' => 'text', 'default_value' => 'Custom cake inquiries'],
            ['key' => 'field_hcb_usp_3', 'label' => 'USP 3', 'name' => 'usp_3', 'type' => 'text', 'default_value' => 'Wholesale & café supply'],
            ['key' => 'field_hcb_promo_title', 'label' => 'Promo Title', 'name' => 'promo_title', 'type' => 'text', 'default_value' => 'Catering, events, and holiday pre-orders'],
            ['key' => 'field_hcb_promo_text', 'label' => 'Promo Text', 'name' => 'promo_text', 'type' => 'textarea', 'default_value' => 'Use flexible content areas to promote subscriptions, corporate gifting, or special occasion cake bookings.'],
        ],
        'location' => [[['param' => 'page_type', 'operator' => '==', 'value' => 'front_page']]],
    ]);
}
add_action('acf/init', 'hcb_register_acf_fields');
