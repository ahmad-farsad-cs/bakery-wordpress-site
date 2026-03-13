<?php if (!defined('ABSPATH')) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="notice-strip">
    <div class="container">
        <span>Fresh pastries, cakes, catering, and online ordering</span>
        <span>Built with custom WordPress + WooCommerce + ACF</span>
    </div>
</div>
<header class="site-header">
    <div class="container header-inner">
        <div class="branding">
            <div class="branding-mark">HB</div>
            <div>
                <p class="site-title"><?php bloginfo('name'); ?></p>
                <p class="site-tagline"><?php bloginfo('description'); ?></p>
            </div>
        </div>
        <nav class="main-navigation">
            <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => false]); ?>
        </nav>
        <div class="header-actions">
            <a class="button secondary" href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart')); ?>">Cart (<?php echo function_exists('WC') && WC()->cart ? intval(WC()->cart->get_cart_contents_count()) : 0; ?>)</a>
            <a class="button" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>">Shop</a>
        </div>
    </div>
</header>
<main>
