<?php
get_header();
while (have_posts()) : the_post(); global $product;
?>
<section class="section">
  <div class="container">
    <div class="hero-grid">
      <div class="card" style="padding:20px;">
        <?php echo woocommerce_get_product_thumbnail('large'); ?>
      </div>
      <div class="card card-body">
        <div class="eyebrow"><?php echo wc_get_product_category_list(get_the_ID(), ', '); ?></div>
        <h1><?php the_title(); ?></h1>
        <div class="price-badge" style="margin-bottom:16px;"><?php echo wp_kses_post($product->get_price_html()); ?></div>
        <div><?php the_content(); ?></div>
        <div style="margin-top:18px;">
          <?php woocommerce_template_single_add_to_cart(); ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endwhile; get_footer(); ?>
