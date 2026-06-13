<?php if (!defined('ABSPATH')) { exit; } ?>
<form role="search" method="get" class="nb-searchform nb-searchform--pro" action="<?php echo esc_url(home_url('/')); ?>" data-nb-live-search>
  <label class="screen-reader-text" for="nb-s"><?php esc_html_e('Buscar productos','mm-neonbulk-prostyle'); ?></label>
  <div class="nb-searchform__wrap">
    <input type="search" id="nb-s" class="nb-searchform__input" placeholder="<?php esc_attr_e('Buscar productos, categorías, marcas o vendedores...','mm-neonbulk-prostyle'); ?>" value="<?php echo esc_attr(get_search_query()); ?>" name="s" autocomplete="off" enterkeyhint="search" />
    <div class="nb-search-suggestions" data-nb-suggestions hidden></div>
  </div>
  <input type="hidden" name="post_type" value="product" />
  <button type="submit" class="nb-searchform__btn" aria-label="<?php esc_attr_e('Buscar','mm-neonbulk-prostyle'); ?>">
    <span aria-hidden="true">⌕</span>
  </button>
</form>
