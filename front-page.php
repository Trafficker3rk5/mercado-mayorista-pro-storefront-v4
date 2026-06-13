<?php get_header(); ?>
<div class="nb-container mm-v4-home">
  <?php do_action('mm_nb_before_page_content'); ?>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <?php if (trim(get_the_content()) !== '') : ?>
      <article <?php post_class('nb-card nb-card--pad mm-v4-home-content'); ?>><div class="nb-prose"><?php the_content(); ?></div></article>
    <?php endif; ?>
  <?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
