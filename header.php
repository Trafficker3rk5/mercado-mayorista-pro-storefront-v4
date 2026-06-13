<?php
if (!defined('ABSPATH')) { exit; }
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="nb-skip" href="#content"><?php esc_html_e('Saltar al contenido','mm-neonbulk-prostyle'); ?></a>

<header class="nb-header <?php echo get_theme_mod('neonbulk_sticky_header', true) ? 'nb-header--sticky' : ''; ?>">
  <div class="nb-header__inner">
    <div class="nb-brand">
      <button class="nb-burger" type="button" aria-label="<?php esc_attr_e('Abrir menú','mm-neonbulk-prostyle'); ?>" aria-expanded="false" data-nb-burger>
        <span></span><span></span><span></span>
      </button>

      <a class="nb-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
        <?php
          if (has_custom_logo()) { the_custom_logo(); }
          else { echo '<span class="nb-logo__text">'.esc_html(get_bloginfo('name')).'</span>'; }
        ?>
      </a>
    </div>

    <div class="nb-search">
      <?php get_search_form(); ?>
    </div>

    <nav class="nb-nav nb-nav--desktop" aria-label="<?php esc_attr_e('Navegación principal','mm-neonbulk-prostyle'); ?>">
      <?php mm_nb_render_marketplace_menu(false); ?>
    </nav>

    <div class="nb-actions">
      <button class="nb-mode" type="button" data-nb-mode aria-label="<?php esc_attr_e('Cambiar modo día/noche','mm-neonbulk-prostyle'); ?>">
        <span class="nb-mode__sun" aria-hidden="true">☀</span>
        <span class="nb-mode__moon" aria-hidden="true">☾</span>
      </button>

      <a class="nb-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="<?php esc_attr_e('Ver carrito','mm-neonbulk-prostyle'); ?>">
        <span class="nb-cart__icon" aria-hidden="true">🛒</span>
        <span class="nb-cart__count"><?php echo function_exists('WC') ? esc_html(WC()->cart ? WC()->cart->get_cart_contents_count() : 0) : '0'; ?></span>
      </a>

      <a class="nb-sell-cta" href="<?php echo esc_url(home_url('/registrar-vendedor/')); ?>">
        <?php esc_html_e('Vender','mm-neonbulk-prostyle'); ?>
      </a>

      <a class="nb-account" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>">
        <?php esc_html_e('Mi cuenta','mm-neonbulk-prostyle'); ?>
      </a>
    </div>
  </div>

  <nav class="nb-nav nb-nav--mobile" data-nb-mobile hidden aria-label="<?php esc_attr_e('Navegación móvil','mm-neonbulk-prostyle'); ?>">
    <div class="nb-nav__mobile-inner">
      <div class="nb-mobile-quick-actions">
        <a class="nb-sell-cta" href="<?php echo esc_url(home_url('/registrar-vendedor/')); ?>"><?php esc_html_e('Vender en Mercado Mayorista','mm-neonbulk-prostyle'); ?></a>
        <a class="nb-account nb-account--mobile" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>"><?php esc_html_e('Crear cuenta / Entrar','mm-neonbulk-prostyle'); ?></a>
      </div>
      <?php mm_nb_render_marketplace_menu(true); ?>
    </div>
  </nav>
</header>



<main id="content" class="nb-main">
