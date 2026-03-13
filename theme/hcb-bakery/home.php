<?php get_header(); ?>
<section class="section"><div class="container"><div class="card card-body"><h1>Blog</h1><?php if (have_posts()) : while (have_posts()) : the_post(); ?><article><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php endwhile; endif; ?></div></div></section>
<?php get_footer(); ?>
