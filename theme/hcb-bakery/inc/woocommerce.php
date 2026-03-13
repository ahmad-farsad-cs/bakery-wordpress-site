<?php
if (!defined('ABSPATH')) {
    exit;
}

function hcb_change_woo_columns() {
    return 3;
}
add_filter('loop_shop_columns', 'hcb_change_woo_columns');

function hcb_woo_support_fragments($fragments) {
    ob_start();
    ?>
    <a class="button secondary" href="<?php echo esc_url(wc_get_cart_url()); ?>">Cart (<?php echo WC()->cart ? intval(WC()->cart->get_cart_contents_count()) : 0; ?>)</a>
    <?php
    $fragments['a.button.secondary'] = ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'hcb_woo_support_fragments');
