<?php get_header(); ?>
<div class="nb-container">
  <div class="nb-card nb-card--pad">
    <h1 class="nb-h1"><?php printf(esc_html__('Resultados para: %s','mm-neonbulk-prostyle'), '<span class="nb-accent">'.esc_html(get_search_query()).'</span>'); ?></h1>
  </div>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('nb-card nb-card--pad'); ?>>
      <h2 class="nb-h2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <div class="nb-prose"><?php the_excerpt(); ?></div>
    </article>
  <?php endwhile; the_posts_pagination(); else: ?>
    <div class="nb-card nb-card--pad"><?php esc_html_e('Sin resultados.','mm-neonbulk-prostyle'); ?></div>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
