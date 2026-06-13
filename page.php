<?php get_header(); ?>
<div class="nb-container">
  <?php do_action('mm_nb_before_page_content'); ?>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('nb-card nb-card--pad'); ?>>
      <h1 class="nb-h1"><?php the_title(); ?></h1>
      <div class="nb-prose"><?php the_content(); ?></div>
    </article>
  <?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
