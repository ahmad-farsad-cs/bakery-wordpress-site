<?php if (!defined('ABSPATH')) { exit; } ?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3><?php bloginfo('name'); ?></h3>
            <p>Commercial-style WordPress bakery website with WooCommerce storefronts, reusable sections, and agency-friendly theme organization.</p>
        </div>
        <div>
            <h3>Visit</h3>
            <p>123 Market Street<br>Montreal, QC<br>Mon–Sat: 7:00 AM – 6:00 PM</p>
        </div>
        <div>
            <h3>Explore</h3>
            <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'fallback_cb' => false]); ?>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. Custom WordPress / WooCommerce theme.</span>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
