<?php
if (!defined('ABSPATH')) {
    exit;
}

define('HCB_THEME_VERSION', '1.0.0');

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/enqueue.php';
require get_template_directory() . '/inc/acf-fields.php';
require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/woocommerce.php';
