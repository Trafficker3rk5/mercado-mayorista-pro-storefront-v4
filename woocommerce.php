<?php
/**
 * WooCommerce wrapper
 */
get_header(); ?>
<div class="nb-container">
  <div class="nb-card nb-card--pad">
    <?php woocommerce_content(); ?>
  </div>
</div>
<?php get_footer(); ?>
