<?php
get_header();
$hero_title = hcb_get_field_value('hero_title', 'Bakery storefront for modern WordPress e-commerce.');
$hero_text = hcb_get_field_value('hero_text', 'Promote products, seasonal collections, events, and online orders with a polished custom WooCommerce experience.');
$hero_eyebrow = hcb_get_field_value('hero_eyebrow', 'Bakery • catering • local delivery');
$hero_image = hcb_get_image_url('hero_image', 'https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=1200&q=80');
$cta_label = hcb_get_field_value('primary_cta_label', 'Order Online');
$cta_link = hcb_get_field_value('primary_cta_link', function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop'));
$cta2_label = hcb_get_field_value('secondary_cta_label', 'Browse Collection');
$cta2_link = hcb_get_field_value('secondary_cta_link', function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop'));
$featured = function_exists('wc_get_products') ? wc_get_products(['status' => 'publish', 'limit' => 6, 'featured' => true, 'return' => 'ids']) : [];
if (empty($featured) && function_exists('wc_get_products')) {
    $featured = wc_get_products(['status' => 'publish', 'limit' => 6, 'return' => 'ids']);
}
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div class="eyebrow"><?php echo esc_html($hero_eyebrow); ?></div>
            <h1><?php echo esc_html($hero_title); ?></h1>
            <p><?php echo esc_html($hero_text); ?></p>
            <div class="hero-actions">
                <a class="button" href="<?php echo esc_url($cta_link); ?>"><?php echo esc_html($cta_label); ?></a>
                <a class="button secondary" href="<?php echo esc_url($cta2_link); ?>"><?php echo esc_html($cta2_label); ?></a>
            </div>
            <div class="hero-stats">
                <div class="card stat"><strong>120+</strong><br>Catalog items</div>
                <div class="card stat"><strong>Same day</strong><br>Local pickup</div>
                <div class="card stat"><strong>B2B ready</strong><br>Wholesale orders</div>
            </div>
        </div>
        <div class="hero-card">
            <img src="<?php echo esc_url($hero_image); ?>" alt="Bakery hero image" style="border-radius:18px; min-height:520px; object-fit:cover; width:100%;">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">Commerce-ready sections</div>
                <h2>Designed like a real small-agency bakery build</h2>
                <p>Custom theme templates, WooCommerce, ACF-managed content, and reusable merchandising sections.</p>
            </div>
        </div>
        <div class="grid-3">
            <article class="card feature-card"><div class="card-body"><h3>Custom storefront</h3><p>Structured around WooCommerce product categories, featured items, and flexible homepage merchandising.</p></div></article>
            <article class="card feature-card"><div class="card-body"><h3>ACF-powered content</h3><p>Marketing sections can be updated by editors without touching theme files or relying on page builders.</p></div></article>
            <article class="card feature-card"><div class="card-body"><h3>Commercial positioning</h3><p>Built for bakery shops, cake studios, and local food brands with promotional sections, seasonal campaigns, and catering CTAs.</p></div></article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">Featured products</div>
                <h2>Best sellers and seasonal highlights</h2>
            </div>
            <a class="button secondary" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>">View shop</a>
        </div>
        <div class="products-grid">
            <?php
            if (!empty($featured)) {
                foreach ($featured as $product_id) {
                    hcb_render_product_card($product_id);
                }
            } else {
                echo '<div class="card card-body"><p>Add WooCommerce products to display featured items here.</p></div>';
            }
            ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-banner">
        <div class="card banner-box">
            <div class="eyebrow">Wholesale & events</div>
            <h2><?php echo esc_html(hcb_get_field_value('promo_title', 'Corporate gifting, catering, and special events')); ?></h2>
            <p><?php echo esc_html(hcb_get_field_value('promo_text', 'Use custom landing pages and inquiry forms for bulk orders, office events, and wedding cake consultations.')); ?></p>
            <a class="button" href="<?php echo esc_url(home_url('/contact')); ?>">Request a quote</a>
        </div>
        <div class="card banner-box">
            <div class="eyebrow">Why this project fits the role</div>
            <p><strong>No page builders.</strong> Custom PHP templates, WooCommerce support, ACF fields, reusable theme structure, and a realistic client-facing store layout.</p>
            <p><strong>Team-friendly.</strong> Clean separation between theme, plugin, assets, and setup scripts for Windows/PowerShell local work.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">Customer trust</div>
                <h2>Testimonials & ordering confidence</h2>
            </div>
        </div>
        <div class="grid-3">
            <article class="card testimonial-card"><div class="card-body"><blockquote>“The ordering experience feels polished and easy. Great for special occasion cakes and pickup scheduling.”</blockquote><strong>— Local customer</strong></div></article>
            <article class="card testimonial-card"><div class="card-body"><blockquote>“Perfect example of how a WordPress bakery site can look custom without relying on heavy builders.”</blockquote><strong>— Small business owner</strong></div></article>
            <article class="card testimonial-card"><div class="card-body"><blockquote>“Strong foundation for a real bakery, café, or dessert brand selling online.”</blockquote><strong>— Project reviewer</strong></div></article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><div><div class="eyebrow">FAQ</div><h2>Ready for typical client questions</h2></div></div>
        <div class="faq-list">
            <div class="card faq-item"><h3 class="faq-question">Can this support real WooCommerce products?</h3><p>Yes. Add products, categories, images, pricing, and inventory in WooCommerce admin, then feature them across the storefront.</p></div>
            <div class="card faq-item"><h3 class="faq-question">Can clients edit homepage content?</h3><p>Yes. ACF fields are registered programmatically so editors can update hero content and promotional areas from WordPress admin.</p></div>
            <div class="card faq-item"><h3 class="faq-question">Can this be extended?</h3><p>Yes. You can add custom post types, custom taxonomies, checkout tweaks, subscriptions, or bakery-specific inquiry forms.</p></div>
        </div>
    </div>
</section>
<?php get_footer(); ?>
