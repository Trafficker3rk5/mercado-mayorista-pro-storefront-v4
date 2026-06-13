<?php
/**
 * Template Name: Full Width (NeonBulk)
 */
get_header(); ?>
<div class="nb-container">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('nb-card nb-card--pad nb-fullwidth'); ?>>
      <h1 class="nb-h1"><?php the_title(); ?></h1>
      <div class="nb-prose"><?php the_content(); ?></div>
    </article>
  <?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
