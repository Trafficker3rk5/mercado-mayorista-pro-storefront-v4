<?php get_header(); ?>
<div class="nb-container nb-grid">
  <section class="nb-content">
    <header class="nb-card nb-card--pad">
      <h1 class="nb-h1"><?php the_archive_title(); ?></h1>
      <div class="nb-muted"><?php the_archive_description(); ?></div>
    </header>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article <?php post_class('nb-card nb-card--pad'); ?>>
        <h2 class="nb-h2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="nb-prose"><?php the_excerpt(); ?></div>
      </article>
    <?php endwhile; the_posts_pagination(); else: ?>
      <div class="nb-card nb-card--pad"><?php esc_html_e('No hay resultados.','mm-neonbulk-prostyle'); ?></div>
    <?php endif; ?>
  </section>
  <aside class="nb-sidebar"><?php get_sidebar(); ?></aside>
</div>
<?php get_footer(); ?>
