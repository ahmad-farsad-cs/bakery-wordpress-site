<?php
get_header();
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <div class="eyebrow">Shop</div>
        <h1><?php woocommerce_page_title(); ?></h1>
        <p>Browse cakes, pastries, bread, gift boxes, and seasonal specials.</p>
      </div>
    </div>
    <?php if (woocommerce_product_loop()) : ?>
      <div class="products-grid">
        <?php while (have_posts()) : the_post(); global $product; ?>
          <article class="card product-tile">
            <a href="<?php the_permalink(); ?>"><?php echo woocommerce_get_product_thumbnail('medium'); ?></a>
            <div class="card-body">
              <div class="eyebrow"><?php echo wc_get_product_category_list(get_the_ID(), ', '); ?></div>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <p class="hcb-mini-meta"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 16)); ?></p>
              <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
                <span class="price-badge"><?php echo wp_kses_post($product->get_price_html()); ?></span>
                <a class="button secondary" href="<?php the_permalink(); ?>">View</a>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
      <?php woocommerce_pagination(); ?>
    <?php else : ?>
      <div class="card card-body"><p>No products found yet.</p></div>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
