<?php
if (!defined('ABSPATH')) {
    exit;
}

function hcb_get_field_value($key, $default = '') {
    if (function_exists('get_field')) {
        $value = get_field($key);
        if ($value !== null && $value !== '') {
            return $value;
        }
    }
    return $default;
}

function hcb_get_image_url($field_key, $fallback = '') {
    $value = hcb_get_field_value($field_key);
    if (is_array($value) && !empty($value['url'])) {
        return $value['url'];
    }
    if (is_numeric($value)) {
        $src = wp_get_attachment_image_src($value, 'large');
        return $src ? $src[0] : $fallback;
    }
    if (is_string($value) && filter_var($value, FILTER_VALIDATE_URL)) {
        return $value;
    }
    return $fallback;
}

function hcb_render_product_card($product_id) {
    $product = wc_get_product($product_id);
    if (!$product) {
        return;
    }
    $image = get_the_post_thumbnail_url($product_id, 'medium') ?: wc_placeholder_img_src();
    ?>
    <article class="card product-tile">
        <a href="<?php echo esc_url(get_permalink($product_id)); ?>">
            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title($product_id)); ?>">
        </a>
        <div class="card-body">
            <div class="eyebrow"><?php echo esc_html(wc_get_product_category_list($product_id, ', ', '', '')); ?></div>
            <h3><a href="<?php echo esc_url(get_permalink($product_id)); ?>"><?php echo esc_html(get_the_title($product_id)); ?></a></h3>
            <p class="hcb-mini-meta"><?php echo wp_kses_post(wp_trim_words(get_post_field('post_content', $product_id), 16)); ?></p>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
                <span class="price-badge"><?php echo wp_kses_post($product->get_price_html()); ?></span>
                <a class="button secondary" href="<?php echo esc_url(get_permalink($product_id)); ?>">View</a>
            </div>
        </div>
    </article>
    <?php
}
