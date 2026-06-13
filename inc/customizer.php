<?php
if (!defined('ABSPATH')) { exit; }

function neonbulk_customize_register($wp_customize) {

  // Panel
  $wp_customize->add_panel('neonbulk_panel', array(
    'title' => __('NeonBulk — Ajustes', 'mm-neonbulk-prostyle'),
    'priority' => 30,
  ));

  // Brand section
  $wp_customize->add_section('neonbulk_brand', array(
    'title' => __('Brand & Estilo', 'mm-neonbulk-prostyle'),
    'panel' => 'neonbulk_panel',
    'priority' => 10,
  ));

  $wp_customize->add_setting('neonbulk_accent', array(
    'default' => '#25D366',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport' => 'refresh',
  ));
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'neonbulk_accent', array(
    'label' => __('Color acento (principal)', 'mm-neonbulk-prostyle'),
    'section' => 'neonbulk_brand',
  )));

  $wp_customize->add_setting('neonbulk_accent2', array(
    'default' => '#7C3AED',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport' => 'refresh',
  ));
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'neonbulk_accent2', array(
    'label' => __('Color acento (secundario)', 'mm-neonbulk-prostyle'),
    'section' => 'neonbulk_brand',
  )));

  $wp_customize->add_setting('neonbulk_default_mode', array(
    'default' => 'light',
    'sanitize_callback' => function($v){ return in_array($v, array('light','dark'), true) ? $v : 'light'; },
  ));
  $wp_customize->add_control('neonbulk_default_mode', array(
    'label' => __('Modo por defecto', 'mm-neonbulk-prostyle'),
    'section' => 'neonbulk_brand',
    'type' => 'select',
    'choices' => array(
      'light' => __('Día (Light)', 'mm-neonbulk-prostyle'),
      'dark' => __('Noche (Dark)', 'mm-neonbulk-prostyle'),
    )
  ));

  // WhatsApp section
  $wp_customize->add_section('neonbulk_whatsapp', array(
    'title' => __('WhatsApp', 'mm-neonbulk-prostyle'),
    'panel' => 'neonbulk_panel',
    'priority' => 20,
  ));

  $wp_customize->add_setting('neonbulk_whatsapp_phone', array(
    'default' => '5215585940084',
    'sanitize_callback' => function($v){ return preg_replace('/\D+/', '', (string)$v); },
  ));
  $wp_customize->add_control('neonbulk_whatsapp_phone', array(
    'label' => __('Teléfono (con código país). Ej: 52155...', 'mm-neonbulk-prostyle'),
    'section' => 'neonbulk_whatsapp',
    'type' => 'text',
  ));

  $wp_customize->add_setting('neonbulk_whatsapp_default_text', array(
    'default' => 'Hola, necesito personalizar mi compra',
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('neonbulk_whatsapp_default_text', array(
    'label' => __('Texto default', 'mm-neonbulk-prostyle'),
    'section' => 'neonbulk_whatsapp',
    'type' => 'text',
  ));

  // Header / UX
  $wp_customize->add_section('neonbulk_header', array(
    'title' => __('Header & UX', 'mm-neonbulk-prostyle'),
    'panel' => 'neonbulk_panel',
    'priority' => 30,
  ));

  $wp_customize->add_setting('neonbulk_sticky_header', array(
    'default' => true,
    'sanitize_callback' => function($v){ return (bool)$v; },
  ));
  $wp_customize->add_control('neonbulk_sticky_header', array(
    'label' => __('Header sticky', 'mm-neonbulk-prostyle'),
    'section' => 'neonbulk_header',
    'type' => 'checkbox',
  ));

  $wp_customize->add_setting('neonbulk_show_topcats', array(
    'default' => true,
    'sanitize_callback' => function($v){ return (bool)$v; },
  ));
  $wp_customize->add_control('neonbulk_show_topcats', array(
    'label' => __('Mostrar menú "Categorías Top" en header (desktop)', 'mm-neonbulk-prostyle'),
    'section' => 'neonbulk_header',
    'type' => 'checkbox',
  ));
}
add_action('customize_register', 'neonbulk_customize_register');

function neonbulk_customizer_css() {
  $accent = get_theme_mod('neonbulk_accent', '#25D366');
  $accent2 = get_theme_mod('neonbulk_accent2', '#7C3AED');
  ?>
  <style>
    :root{
      --nb-accent: <?php echo esc_html($accent); ?>;
      --nb-accent2: <?php echo esc_html($accent2); ?>;
    }
  </style>
  <?php
}
add_action('wp_head', 'neonbulk_customizer_css', 20);
