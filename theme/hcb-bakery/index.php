<?php get_header(); ?>
<section class="section">
  <div class="container">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article class="card card-body" style="margin-bottom:20px;">
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
      </article>
    <?php endwhile; else : ?>
      <div class="card card-body"><p>No content found.</p></div>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
