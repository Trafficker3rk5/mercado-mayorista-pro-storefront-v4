<?php
/**
 * Mercado Mayorista Pro Storefront V4 — Mercado Mayorista
 * Developed and protected by Trafficker.com.mx
 */

if (!defined('ABSPATH')) { exit; }

define('NEONBULK_VER', '4.0.0');
define('NEONBULK_DIR', get_template_directory());
define('NEONBULK_URI', get_template_directory_uri());
define('MM_NB_THEME_AUTHOR', 'Trafficker.com.mx');
define('MM_NB_THEME_AUTHOR_URI', 'https://trafficker.com.mx');
define('MM_NB_THEME_LICENSE', 'PROPRIETARY_COMMERCIAL');
define('MM_NB_THEME_OWNER', 'Trafficker.com.mx / MercadoMayorista.com.mx');

/**
 * Setup theme
 */
function neonbulk_setup() {
  load_theme_textdomain('mm-neonbulk-prostyle', NEONBULK_DIR . '/languages');

  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array(
    'height' => 64,
    'width'  => 240,
    'flex-height' => true,
    'flex-width'  => true,
  ));
  add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
  add_theme_support('align-wide');
  add_theme_support('responsive-embeds');
  add_theme_support('editor-styles');
  add_editor_style('assets/css/editor.css');

  // WooCommerce
  add_theme_support('woocommerce');
  add_theme_support('wc-product-gallery-zoom');
  add_theme_support('wc-product-gallery-lightbox');
  add_theme_support('wc-product-gallery-slider');

  register_nav_menus(array(
    'primary' => __('Menú Principal', 'mm-neonbulk-prostyle'),
    'topcats' => __('Categorías Top', 'mm-neonbulk-prostyle'),
    'footer'  => __('Menú Footer', 'mm-neonbulk-prostyle'),
  ));
}
add_action('after_setup_theme', 'neonbulk_setup');

/**
 * Enqueue assets
 */
function neonbulk_assets() {
  // Minimal base: keep small and cacheable
  wp_enqueue_style('neonbulk-theme', NEONBULK_URI . '/assets/css/theme.css', array(), NEONBULK_VER);
  wp_enqueue_style('neonbulk-woo',   NEONBULK_URI . '/assets/css/woocommerce.css', array('neonbulk-theme'), NEONBULK_VER);

  wp_enqueue_script('neonbulk-theme', NEONBULK_URI . '/assets/js/theme.js', array(), NEONBULK_VER, true);

  $phone = get_theme_mod('neonbulk_whatsapp_phone', '5215585940084');
  $default_text = get_theme_mod('neonbulk_whatsapp_default_text', 'Hola, necesito personalizar mi compra');

  wp_localize_script('neonbulk-theme', 'NEONBULK', array(
    'ajaxUrl' => admin_url('admin-ajax.php'),
    'waPhone' => preg_replace('/\D+/', '', (string)$phone),
    'waDefaultText' => (string)$default_text,
    'siteName' => get_bloginfo('name'),
  ));
}
add_action('wp_enqueue_scripts', 'neonbulk_assets');

/**
 * Customizer options
 */
require_once NEONBULK_DIR . '/inc/customizer.php';

/**
 * Helpers
 */
function neonbulk_get_mode_class() {
  // Default mode from customizer; actual toggle persisted client-side in localStorage
  $default = get_theme_mod('neonbulk_default_mode', 'light');
  return $default === 'dark' ? 'is-dark' : 'is-light';
}

function neonbulk_whatsapp_url($text) {
  $phone = get_theme_mod('neonbulk_whatsapp_phone', '5215585940084');
  $phone = preg_replace('/\D+/', '', (string)$phone);
  $text = rawurlencode((string)$text);
  return "https://api.whatsapp.com/send/?phone={$phone}&text={$text}&type=phone_number&app_absent=0";
}

/**
 * Full-width page template support (for Elementor or Gutenberg layouts)
 */
function neonbulk_register_page_templates($templates) {
  $templates['templates/template-fullwidth.php'] = __('Full Width (NeonBulk)', 'mm-neonbulk-prostyle');
  return $templates;
}
add_filter('theme_page_templates', 'neonbulk_register_page_templates');

function neonbulk_load_page_template($template) {
  if (is_page()) {
    $tpl = get_page_template_slug(get_queried_object_id());
    if ($tpl === 'templates/template-fullwidth.php') {
      $candidate = NEONBULK_DIR . '/templates/template-fullwidth.php';
      if (file_exists($candidate)) return $candidate;
    }
  }
  return $template;
}
add_filter('template_include', 'neonbulk_load_page_template');

/**
 * Performance: remove emoji scripts, keep lean.
 */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/**
 * Optional: Reduce WooCommerce styles (we bring our own)
 */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

/**
 * Add body class for default mode
 */
function neonbulk_body_classes($classes) {
  $classes[] = neonbulk_get_mode_class();
  $classes[] = 'nb-theme';
  return $classes;
}
add_filter('body_class', 'neonbulk_body_classes');


/**
 * Shortcode: [nb_whatsapp text="..."]
 * Optional: place a WhatsApp button anywhere (Elementor / Gutenberg).
 */
function neonbulk_shortcode_whatsapp($atts) {
  $atts = shortcode_atts(array(
    'text' => get_theme_mod('neonbulk_whatsapp_default_text', 'Hola, necesito personalizar mi compra'),
    'label' => __('WhatsApp','mm-neonbulk-prostyle'),
    'class' => 'nb-btn nb-btn--wa',
  ), $atts, 'nb_whatsapp');

  $url = esc_url(neonbulk_whatsapp_url($atts['text']));
  $label = esc_html($atts['label']);
  $class = esc_attr($atts['class']);
  return '<a class="'.$class.'" target="_blank" rel="noopener" href="'.$url.'">'.$label.'</a>';
}
add_shortcode('nb_whatsapp', 'neonbulk_shortcode_whatsapp');


/**
 * Widgets
 */
function neonbulk_widgets_init() {
  register_sidebar(array(
    'name'          => __('Sidebar', 'mm-neonbulk-prostyle'),
    'id'            => 'sidebar-1',
    'description'   => __('Widgets de barra lateral.', 'mm-neonbulk-prostyle'),
    'before_widget' => '<section id="%1$s" class="widget %2$s nb-card nb-card--pad">',
    'after_widget'  => '</section>',
    'before_title'  => '<h3 class="widget-title nb-h3">',
    'after_title'   => '</h3>',
  ));

  register_sidebar(array(
    'name'          => __('Footer', 'mm-neonbulk-prostyle'),
    'id'            => 'footer-1',
    'description'   => __('Widgets del footer.', 'mm-neonbulk-prostyle'),
    'before_widget' => '<section id="%1$s" class="widget %2$s">',
    'after_widget'  => '</section>',
    'before_title'  => '<h3 class="widget-title nb-h3">',
    'after_title'   => '</h3>',
  ));
}
add_action('widgets_init', 'neonbulk_widgets_init');


/**
 * Performance tweaks (safe defaults)
 */
function neonbulk_perf_tweaks() {
  // Disable emoji scripts/styles
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('admin_print_styles', 'print_emoji_styles');

  // Remove global styles SVG filters (WP 5.9+) if not needed
  remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
  remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');
}
add_action('init', 'neonbulk_perf_tweaks');


/**
 * Trafficker.com.mx IP / compatibility layer.
 * Non-invasive: no template overrides required, so WooCommerce can use current core templates.
 */
function mm_nb_declares_woocommerce_compatibility() {
  if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
    \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cart_checkout_blocks', __FILE__, true);
  }
}
add_action('before_woocommerce_init', 'mm_nb_declares_woocommerce_compatibility');

/**
 * Proprietary theme signature for administrative identification.
 */
function mm_nb_theme_signature_comment() {
  echo "\n<!-- Mercado Mayorista Pro Storefront V4 v" . esc_html(NEONBULK_VER) . " | Developed by Trafficker.com.mx | Proprietary commercial theme for MercadoMayorista.com.mx -->\n";
}
add_action('wp_head', 'mm_nb_theme_signature_comment', 0);

function mm_nb_admin_menu() {
  add_theme_page(
    __('Propiedad del tema', 'mm-neonbulk-prostyle'),
    __('Propiedad del tema', 'mm-neonbulk-prostyle'),
    'manage_options',
    'mm-neonbulk-ip',
    'mm_nb_render_ip_page'
  );
}
add_action('admin_menu', 'mm_nb_admin_menu');

function mm_nb_render_ip_page() {
  if (!current_user_can('manage_options')) { return; }
  ?>
  <div class="wrap">
    <h1><?php esc_html_e('Mercado Mayorista Pro Storefront V4', 'mm-neonbulk-prostyle'); ?></h1>
    <p><strong><?php esc_html_e('Autor:', 'mm-neonbulk-prostyle'); ?></strong> Trafficker.com.mx</p>
    <p><strong><?php esc_html_e('Propietario / uso autorizado:', 'mm-neonbulk-prostyle'); ?></strong> MercadoMayorista.com.mx</p>
    <p><strong><?php esc_html_e('Versión:', 'mm-neonbulk-prostyle'); ?></strong> <?php echo esc_html(NEONBULK_VER); ?></p>
    <p><strong><?php esc_html_e('Licencia:', 'mm-neonbulk-prostyle'); ?></strong> <?php esc_html_e('Comercial propietaria. Todos los derechos reservados.', 'mm-neonbulk-prostyle'); ?></p>
    <p><?php esc_html_e('Prohibida la redistribución, reventa, copia, empaquetado o modificación no autorizada del tema fuera del proyecto autorizado.', 'mm-neonbulk-prostyle'); ?></p>
  </div>
  <?php
}




/**
 * Mercado Mayorista category navigation.
 * Uses the assigned "Categorías Top" menu when available; otherwise falls back to WooCommerce product categories.
 */
function mm_nb_render_category_links($context = 'rail') {
  $context = in_array($context, array('rail','mobile'), true) ? $context : 'rail';
  $menu_class = $context === 'mobile'
    ? 'nb-topcats__menu nb-topcats__menu--mobile nb-category-menu-mobile'
    : 'nb-topcats__menu nb-category-rail__menu';

  if (has_nav_menu('topcats')) {
    wp_nav_menu(array(
      'theme_location' => 'topcats',
      'container' => false,
      'menu_class' => $menu_class,
      'fallback_cb' => '__return_false',
    ));
    return;
  }

  if (!taxonomy_exists('product_cat')) { return; }

  $terms = get_terms(array(
    'taxonomy' => 'product_cat',
    'hide_empty' => false,
    'number' => 12,
    'parent' => 0,
    'orderby' => 'count',
    'order' => 'DESC',
  ));
  if (is_wp_error($terms) || empty($terms)) { return; }

  echo '<ul class="' . esc_attr($menu_class) . '">';
  foreach ($terms as $term) {
    $url = get_term_link($term);
    if (is_wp_error($url)) { continue; }
    $count = isset($term->count) ? (int) $term->count : 0;
    echo '<li><a href="' . esc_url($url) . '"><span>' . esc_html($term->name) . '</span>';
    if ($count > 0) { echo '<small>' . esc_html($count) . '</small>'; }
    echo '</a></li>';
  }
  echo '</ul>';
}

/**
 * Mercado Mayorista UX navigation fallback.
 * Creates a clearer buyer/seller navigation even when no WP menu is assigned.
 */
function mm_nb_render_marketplace_menu($mobile = false) {
  if (has_nav_menu('primary')) {
    wp_nav_menu(array(
      'theme_location' => 'primary',
      'container' => false,
      'menu_class' => $mobile ? 'nb-menu nb-menu--mobile' : 'nb-menu',
      'fallback_cb' => '__return_false',
    ));
    return;
  }

  $items = array(
    array('label' => 'Inicio', 'url' => home_url('/')),
    array('label' => 'Categorías', 'url' => function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/tienda/')),
    array('label' => 'Ofertas', 'url' => home_url('/ofertas/')),
    array('label' => 'Vendedores', 'url' => home_url('/vendedores/')),
    array('label' => 'Vender', 'url' => home_url('/registrar-vendedor/'), 'class' => 'is-seller'),
    array('label' => 'Planes', 'url' => home_url('/planes-vendedor/')),
    array('label' => 'Ayuda', 'url' => home_url('/ayuda/')),
  );

  echo '<ul class="' . esc_attr($mobile ? 'nb-menu nb-menu--mobile nb-menu--structured' : 'nb-menu nb-menu--structured') . '">';
  foreach ($items as $item) {
    echo '<li class="' . esc_attr($item['class'] ?? '') . '"><a href="' . esc_url($item['url']) . '">' . esc_html($item['label']) . '</a></li>';
  }
  echo '</ul>';
}



/**
 * UX Pro 3.2.8 — categorías laterales, nunca como bloque superior.
 * Se muestra solo en escritorio y queda fuera del contenido para que los productos suban primero.
 */
function mm_nb_render_left_category_rail() {
  if (is_admin()) { return; }
  ?>
  <aside class="nb-category-left-rail" aria-label="<?php esc_attr_e('Categorías de productos', 'mm-neonbulk-prostyle'); ?>">
    <div class="nb-category-left-rail__head">
      <strong><?php esc_html_e('Categorías', 'mm-neonbulk-prostyle'); ?></strong>
      <span><?php esc_html_e('Explora el catálogo', 'mm-neonbulk-prostyle'); ?></span>
    </div>
    <?php mm_nb_render_category_links('rail'); ?>
  </aside>
  <?php
}
add_action('wp_footer', 'mm_nb_render_left_category_rail', 7);

/**
 * Product ficha: commercial information blocks for trust and conversion.
 */
function mm_nb_single_product_commercial_info() {
  if (!function_exists('wc_get_product')) { return; }
  global $product;
  if (!$product instanceof WC_Product) { return; }

  $stock = $product->managing_stock() ? $product->get_stock_quantity() : '';
  $stock_label = $product->is_in_stock() ? ($stock !== '' && $stock !== null ? $stock . ' disponibles' : 'Disponible') : 'Agotado';
  $delivery = get_post_meta($product->get_id(), '_mm_delivery_time', true) ?: get_theme_mod('neonbulk_default_delivery_time', 'A confirmar con el vendedor');
  $payment = get_theme_mod('neonbulk_default_payment_methods', 'Transferencia, depósito o pago seguro en la plataforma');
  $vendor_id = (int) get_post_meta($product->get_id(), '_mm_vendor_id', true);
  if (!$vendor_id) { $vendor_id = (int) get_post_field('post_author', $product->get_id()); }
  $vendor_name = $vendor_id ? (get_user_meta($vendor_id, 'mm_store_name', true) ?: get_the_author_meta('display_name', $vendor_id)) : get_bloginfo('name');
  $vendor_url = ($vendor_id && class_exists('MM_MV_Core') && method_exists('MM_MV_Core', 'get_vendor_store_url')) ? MM_MV_Core::get_vendor_store_url($vendor_id) : '';
  ?>
  <section class="nb-product-info-grid" aria-label="Información comercial del producto">
    <div class="nb-product-info"><strong>Existencias</strong><span><?php echo esc_html($stock_label); ?></span></div>
    <div class="nb-product-info"><strong>Vendedor</strong><span><?php if ($vendor_url) : ?><a href="<?php echo esc_url($vendor_url); ?>"><?php echo esc_html($vendor_name); ?></a><?php else : echo esc_html($vendor_name); endif; ?></span></div>
    <div class="nb-product-info"><strong>Entrega</strong><span><?php echo esc_html($delivery); ?></span></div>
    <div class="nb-product-info"><strong>Pago</strong><span><?php echo esc_html($payment); ?></span></div>
  </section>
  <?php
}
add_action('woocommerce_single_product_summary', 'mm_nb_single_product_commercial_info', 12);

function mm_nb_single_product_short_description_block() {
  global $post;
  if (!$post instanceof WP_Post) { return; }
  $excerpt = trim($post->post_excerpt);
  if (!$excerpt) { return; }
  echo '<section class="nb-product-description-card"><h3>Descripción rápida</h3><div>' . wp_kses_post(wpautop($excerpt)) . '</div></section>';
}
add_action('woocommerce_single_product_summary', 'mm_nb_single_product_short_description_block', 13);

function mm_nb_loop_product_microdata() {
  if (!function_exists('wc_get_product')) { return; }
  global $product;
  if (!$product instanceof WC_Product) { return; }
  $stock = $product->is_in_stock() ? 'Disponible' : 'Agotado';
  $vendor_id = (int) get_post_meta($product->get_id(), '_mm_vendor_id', true);
  $vendor = $vendor_id ? (get_user_meta($vendor_id, 'mm_store_name', true) ?: get_the_author_meta('display_name', $vendor_id)) : '';
  echo '<div class="nb-loop-product-facts"><span>' . esc_html($stock) . '</span>';
  if ($vendor) { echo '<span>' . esc_html($vendor) . '</span>'; }
  echo '</div>';
}
add_action('woocommerce_after_shop_loop_item_title', 'mm_nb_loop_product_microdata', 11);

/**
 * WooCommerce loop conversion layer. Replaces old template overrides with safe hooks.
 */
function mm_nb_product_buy_now_url($product) {
  if (!$product instanceof WC_Product) { return ''; }
  if ($product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) {
    return add_query_arg(array(
      'add-to-cart' => $product->get_id(),
      'quantity'    => 1,
      'nb_buy_now'  => 1,
    ), wc_get_checkout_url());
  }
  return get_permalink($product->get_id());
}

function mm_nb_loop_conversion_actions() {
  global $product;
  if (!$product instanceof WC_Product) { return; }

  $title     = $product->get_name();
  $sku       = $product->get_sku();
  $permalink = get_permalink($product->get_id());
  $img       = get_the_post_thumbnail_url($product->get_id(), 'woocommerce_thumbnail');
  ?>
  <div class="nb-loop-actions" data-mm-nb-product-actions>
    <a class="nb-btn nb-btn--primary nb-btn--buy" href="<?php echo esc_url(mm_nb_product_buy_now_url($product)); ?>">
      <?php esc_html_e('Comprar ahora', 'mm-neonbulk-prostyle'); ?>
    </a>
    <button type="button"
      class="nb-btn nb-btn--wa nb-btn--wa2 nb-wa-open"
      data-nb-wa-open="1"
      data-nb-title="<?php echo esc_attr($title); ?>"
      data-nb-sku="<?php echo esc_attr($sku); ?>"
      data-nb-url="<?php echo esc_url($permalink); ?>"
      data-nb-img="<?php echo esc_url($img); ?>">
      <?php esc_html_e('Comprar por WhatsApp', 'mm-neonbulk-prostyle'); ?>
    </button>
  </div>
  <?php if ($sku) : ?>
    <div class="nb-pcard__meta"><span class="nb-pmeta">SKU: <?php echo esc_html($sku); ?></span></div>
  <?php endif;
}
add_action('woocommerce_after_shop_loop_item', 'mm_nb_loop_conversion_actions', 12);

function mm_nb_single_wholesale_trust_box() {
  if (!is_product()) { return; }
  ?>
  <div class="nb-wholesale-box" aria-label="<?php esc_attr_e('Beneficios mayoristas', 'mm-neonbulk-prostyle'); ?>">
    <span><?php esc_html_e('Venta al mayoreo', 'mm-neonbulk-prostyle'); ?></span>
    <span><?php esc_html_e('Cotización por volumen', 'mm-neonbulk-prostyle'); ?></span>
    <span><?php esc_html_e('Atención por WhatsApp', 'mm-neonbulk-prostyle'); ?></span>
    <span><?php esc_html_e('Pago seguro', 'mm-neonbulk-prostyle'); ?></span>
  </div>
  <?php
}
add_action('woocommerce_single_product_summary', 'mm_nb_single_wholesale_trust_box', 11);

function mm_nb_single_whatsapp_button() {
  global $product;
  if (!$product instanceof WC_Product) { return; }
  $title = $product->get_name();
  $sku   = $product->get_sku();
  $url   = get_permalink($product->get_id());
  $img   = get_the_post_thumbnail_url($product->get_id(), 'woocommerce_thumbnail');
  ?>
  <button type="button"
    class="nb-btn nb-btn--wa nb-btn--wa2 nb-single-wa nb-wa-open"
    data-nb-wa-open="1"
    data-nb-title="<?php echo esc_attr($title); ?>"
    data-nb-sku="<?php echo esc_attr($sku); ?>"
    data-nb-url="<?php echo esc_url($url); ?>"
    data-nb-img="<?php echo esc_url($img); ?>">
    <?php esc_html_e('Solicitar precio de distribuidor por WhatsApp', 'mm-neonbulk-prostyle'); ?>
  </button>
  <?php
}
add_action('woocommerce_single_product_summary', 'mm_nb_single_whatsapp_button', 35);

/**
 * Redirect Buy Now intent to checkout after add-to-cart.
 */
function mm_nb_buy_now_redirect($url) {
  if (isset($_REQUEST['nb_buy_now'])) {
    return wc_get_checkout_url();
  }
  return $url;
}
add_filter('woocommerce_add_to_cart_redirect', 'mm_nb_buy_now_redirect');

/**
 * Keep internal marketplace pages out of accidental public widgets/search, when plugins expose them.
 */
function mm_nb_noindex_sensitive_vendor_pages() {
  if (is_page(array('store-manager', 'vendor-registration', 'vendor-membership'))) {
    echo "\n<meta name=\"robots\" content=\"noindex,nofollow\">\n";
  }
}
add_action('wp_head', 'mm_nb_noindex_sensitive_vendor_pages', 1);


/**
 * UX Pro Patch 3.2.5 — búsqueda real de marketplace, contraste AA y login usable.
 * Implementado por Trafficker.com.mx sin sobrescribir templates de WooCommerce.
 */
function mm_nb_is_product_search_query($query) {
  return $query instanceof WP_Query && $query->is_search() && !$query->is_admin() && (isset($_GET['post_type']) && sanitize_key(wp_unslash($_GET['post_type'])) === 'product');
}

function mm_nb_force_product_search($query) {
  if (is_admin() || !$query->is_main_query() || !$query->is_search()) { return; }
  $query->set('post_type', 'product');
  $query->set('posts_per_page', 24);
}
add_action('pre_get_posts', 'mm_nb_force_product_search', 20);

function mm_nb_search_join($join, $query) {
  if (!mm_nb_is_product_search_query($query)) { return $join; }
  global $wpdb;
  $join .= " LEFT JOIN {$wpdb->postmeta} mm_nb_pm ON ({$wpdb->posts}.ID = mm_nb_pm.post_id) ";
  $join .= " LEFT JOIN {$wpdb->term_relationships} mm_nb_tr ON ({$wpdb->posts}.ID = mm_nb_tr.object_id) ";
  $join .= " LEFT JOIN {$wpdb->term_taxonomy} mm_nb_tt ON (mm_nb_tr.term_taxonomy_id = mm_nb_tt.term_taxonomy_id AND mm_nb_tt.taxonomy IN ('product_cat','product_tag','pa_marca','pa_brand')) ";
  $join .= " LEFT JOIN {$wpdb->terms} mm_nb_t ON (mm_nb_tt.term_id = mm_nb_t.term_id) ";
  $join .= " LEFT JOIN {$wpdb->users} mm_nb_u ON ({$wpdb->posts}.post_author = mm_nb_u.ID) ";
  $join .= " LEFT JOIN {$wpdb->usermeta} mm_nb_um ON (mm_nb_u.ID = mm_nb_um.user_id AND mm_nb_um.meta_key IN ('mm_store_name','nickname','first_name','last_name')) ";
  return $join;
}
add_filter('posts_join', 'mm_nb_search_join', 10, 2);

function mm_nb_search_where($where, $query) {
  if (!mm_nb_is_product_search_query($query)) { return $where; }
  global $wpdb;
  $raw = $query->get('s');
  $term = trim((string)$raw);
  if ($term === '') { return $where; }
  $like = '%' . $wpdb->esc_like($term) . '%';
  $extra = $wpdb->prepare(" OR mm_nb_pm.meta_value LIKE %s OR mm_nb_t.name LIKE %s OR mm_nb_t.slug LIKE %s OR mm_nb_u.display_name LIKE %s OR mm_nb_um.meta_value LIKE %s ", $like, $like, $like, $like, $like);
  $where = preg_replace('/\)\s*AND\s*\(\s*' . preg_quote($wpdb->posts, '/') . "\.post_password\s*=\s*''\s*\)/", $extra . ") AND ({$wpdb->posts}.post_password = '')", $where, 1);
  return $where;
}
add_filter('posts_where', 'mm_nb_search_where', 10, 2);

function mm_nb_search_distinct($distinct, $query) {
  if (mm_nb_is_product_search_query($query)) { return 'DISTINCT'; }
  return $distinct;
}
add_filter('posts_distinct', 'mm_nb_search_distinct', 10, 2);

function mm_nb_ajax_search_suggestions() {
  check_ajax_referer('mm_nb_search', 'nonce');
  $term = sanitize_text_field(wp_unslash($_GET['term'] ?? ''));
  if (mb_strlen($term) < 2) { wp_send_json_success([]); }
  $items = [];
  $products = wc_get_products([
    'status' => 'publish',
    'limit' => 6,
    's' => $term,
    'return' => 'objects',
  ]);
  foreach ($products as $product) {
    $items[] = [
      'type' => 'Producto',
      'title' => $product->get_name(),
      'url' => get_permalink($product->get_id()),
      'image' => wp_get_attachment_image_url($product->get_image_id(), 'thumbnail') ?: wc_placeholder_img_src('thumbnail'),
      'meta' => wp_strip_all_tags($product->get_price_html()),
    ];
  }
  $cats = get_terms(['taxonomy'=>'product_cat','hide_empty'=>false,'number'=>4,'search'=>$term]);
  if (!is_wp_error($cats)) {
    foreach ($cats as $cat) {
      $items[] = ['type'=>'Categoría','title'=>$cat->name,'url'=>get_term_link($cat),'image'=>'','meta'=>$cat->count . ' productos'];
    }
  }
  $vendors = get_users(['search'=>'*' . $term . '*','search_columns'=>['display_name','user_login','user_email'],'number'=>4]);
  foreach ($vendors as $vendor) {
    $store = get_user_meta($vendor->ID, 'mm_store_name', true);
    if (!$store && stripos($vendor->display_name, $term) === false) { continue; }
    $url = class_exists('MM_MV_Core') ? MM_MV_Core::get_vendor_store_url($vendor->ID) : get_author_posts_url($vendor->ID);
    $items[] = ['type'=>'Vendedor','title'=>$store ?: $vendor->display_name,'url'=>$url,'image'=>get_avatar_url($vendor->ID, ['size'=>96]),'meta'=>'Tienda mayorista'];
  }
  wp_send_json_success(array_slice($items, 0, 10));
}
add_action('wp_ajax_mm_nb_search_suggestions', 'mm_nb_ajax_search_suggestions');
add_action('wp_ajax_nopriv_mm_nb_search_suggestions', 'mm_nb_ajax_search_suggestions');

function mm_nb_localize_search_nonce() {
  wp_localize_script('neonbulk-theme', 'MM_NB_PRO', [
    'ajaxUrl' => admin_url('admin-ajax.php'),
    'searchNonce' => wp_create_nonce('mm_nb_search'),
  ]);
}
add_action('wp_enqueue_scripts', 'mm_nb_localize_search_nonce', 30);

function mm_nb_login_password_toggle() {
  echo '<script>document.documentElement.classList.add("mm-nb-pass-ready");</script>';
}
add_action('login_head', 'mm_nb_login_password_toggle');


function mm_nb_login_password_toggle_assets() {
  ?>
  <style>
    .mm-password-wrap{position:relative;display:block}.mm-password-wrap input{padding-right:48px!important}.mm-password-toggle{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:36px;height:36px;border-radius:10px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;display:grid;place-content:center;cursor:pointer}
  </style>
  <script>
  document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('input[type="password"]').forEach(function(input){
      if(input.dataset.mmPasswordReady==='1') return; input.dataset.mmPasswordReady='1';
      var wrap=document.createElement('span'); wrap.className='mm-password-wrap'; input.parentNode.insertBefore(wrap,input); wrap.appendChild(input);
      var btn=document.createElement('button'); btn.type='button'; btn.className='mm-password-toggle'; btn.setAttribute('aria-label','Mostrar contraseña'); btn.textContent='👁'; wrap.appendChild(btn);
      btn.addEventListener('click',function(){var show=input.type==='password'; input.type=show?'text':'password'; btn.textContent=show?'🙈':'👁'; btn.setAttribute('aria-label',show?'Ocultar contraseña':'Mostrar contraseña');});
    });
  });
  </script>
  <?php
}
add_action('login_enqueue_scripts', 'mm_nb_login_password_toggle_assets');


/**
 * Mercado Mayorista Pro Storefront V4
 * Reestructura completa de home/tienda: producto primero, tarjetas propias, categorías a la izquierda.
 */
function mm_v4_vendor_name($product) {
  if (!$product instanceof WC_Product) { return ''; }
  $vendor_id = (int) get_post_meta($product->get_id(), '_mm_vendor_id', true);
  if (!$vendor_id) { $vendor_id = (int) get_post_field('post_author', $product->get_id()); }
  if (!$vendor_id) { return ''; }
  return get_user_meta($vendor_id, 'mm_store_name', true) ?: get_the_author_meta('display_name', $vendor_id);
}

function mm_v4_buy_url($product) {
  if (!$product instanceof WC_Product) { return ''; }
  if ($product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) {
    return add_query_arg(array('add-to-cart' => $product->get_id()), function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/carrito/'));
  }
  return get_permalink($product->get_id());
}

function mm_v4_product_card($product_id = 0) {
  if (!function_exists('wc_get_product')) { return; }
  $product = $product_id ? wc_get_product($product_id) : wc_get_product(get_the_ID());
  if (!$product instanceof WC_Product) { return; }
  $id = $product->get_id();
  $title = $product->get_name();
  $url = get_permalink($id);
  $sku = $product->get_sku();
  $vendor = mm_v4_vendor_name($product);
  $price = $product->get_price_html();
  $img = $product->get_image('woocommerce_thumbnail', array('class' => 'mm-v4-card__img', 'loading' => 'lazy'));
  $rating = (float) $product->get_average_rating();
  $reviews = (int) $product->get_review_count();
  $stock = $product->is_in_stock();
  $cat_names = wp_get_post_terms($id, 'product_cat', array('fields' => 'names'));
  $primary_cat = !empty($cat_names) && !is_wp_error($cat_names) ? $cat_names[0] : 'Mayoreo';
  $wa_img = get_the_post_thumbnail_url($id, 'woocommerce_thumbnail');
  $discount = '';
  if ($product->is_on_sale()) {
    $regular = (float) $product->get_regular_price();
    $sale = (float) $product->get_sale_price();
    $discount = ($regular > 0 && $sale > 0 && $sale < $regular) ? '-' . round((($regular - $sale) / $regular) * 100) . '%' : 'Oferta';
  }
  ?>
  <li <?php wc_product_class('mm-v4-card', $product); ?>>
    <article class="mm-v4-card__box">
      <a class="mm-v4-card__media" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($title); ?>">
        <?php if ($discount) : ?><span class="mm-v4-badge mm-v4-badge--deal"><?php echo esc_html($discount); ?></span><?php endif; ?>
        <span class="mm-v4-badge mm-v4-badge--stock <?php echo $stock ? 'is-in' : 'is-out'; ?>"><?php echo esc_html($stock ? 'Disponible' : 'Agotado'); ?></span>
        <?php echo wp_kses_post($img); ?>
      </a>
      <div class="mm-v4-card__body">
        <div class="mm-v4-card__meta"><span><?php echo esc_html($primary_cat); ?></span><?php if ($sku) : ?><small>SKU <?php echo esc_html($sku); ?></small><?php endif; ?></div>
        <h2 class="mm-v4-card__title"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a></h2>
        <div class="mm-v4-card__trust"><span class="mm-v4-stars"><?php echo $rating > 0 ? esc_html(str_repeat('★', max(1, min(5, (int) round($rating))))) : '★★★★★'; ?></span><span><?php echo $reviews > 0 ? esc_html($reviews . ' reseñas') : esc_html('Proveedor mayorista'); ?></span></div>
        <?php if ($vendor) : ?><div class="mm-v4-card__vendor">🏬 <?php echo esc_html($vendor); ?></div><?php endif; ?>
        <?php if ($price) : ?><div class="mm-v4-card__price"><?php echo wp_kses_post($price); ?></div><?php endif; ?>
        <div class="mm-v4-card__chips"><span>Mayoreo</span><span>Cotiza volumen</span><span>WhatsApp</span></div>
        <div class="mm-v4-card__actions"><a class="mm-v4-btn mm-v4-btn--buy" href="<?php echo esc_url(mm_v4_buy_url($product)); ?>">Comprar</a><button type="button" class="mm-v4-btn mm-v4-btn--wa nb-wa-open" data-nb-wa-open="1" data-nb-title="<?php echo esc_attr($title); ?>" data-nb-sku="<?php echo esc_attr($sku); ?>" data-nb-url="<?php echo esc_url($url); ?>" data-nb-img="<?php echo esc_url($wa_img); ?>">WhatsApp</button></div>
      </div>
    </article>
  </li>
  <?php
}

function mm_v4_product_grid($args = array()) {
  if (!function_exists('wc_get_products')) { return; }
  $args = wp_parse_args($args, array('status'=>'publish','limit'=>20,'orderby'=>'date','order'=>'DESC','return'=>'ids','visibility'=>'visible'));
  $ids = wc_get_products($args);
  echo '<section class="mm-v4-storefront" aria-label="Productos de Mercado Mayorista">';
  echo '<div class="mm-v4-storefront__head"><div><strong>Productos mayoristas</strong><span>Explora el catálogo, compra directo o cotiza volumen por WhatsApp.</span></div><a href="' . esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/tienda/')) . '">Ver tienda</a></div>';
  if (!empty($ids)) { echo '<ul class="products mm-v4-products-grid">'; foreach ($ids as $id) { mm_v4_product_card($id); } echo '</ul>'; }
  else { echo '<div class="mm-v4-empty">Todavía no hay productos publicados visibles.</div>'; }
  echo '</section>';
}

function mm_v4_front_products() { if (is_front_page()) { mm_v4_product_grid(array('limit'=>20)); } }
add_action('mm_nb_before_page_content', 'mm_v4_front_products', 1);

function mm_v4_loop_setup() {
  if (!class_exists('WooCommerce')) { return; }
  remove_action('woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10);
  remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
  remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);
  remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
  remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
  remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
  remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5);
  remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
  remove_action('woocommerce_after_shop_loop_item_title', 'mm_nb_loop_product_microdata', 11);
  remove_action('woocommerce_after_shop_loop_item', 'mm_nb_loop_conversion_actions', 12);
  add_action('woocommerce_before_shop_loop_item', function(){ mm_v4_product_card(get_the_ID()); }, 5);
}
add_action('wp', 'mm_v4_loop_setup', 30);
add_filter('woocommerce_product_loop_start', function($html){ return '<ul class="products mm-v4-products-grid">'; }, 20);

function mm_v4_render_left_category_rail() {
  if (is_admin()) { return; }
  ?>
  <aside class="mm-v4-category-rail" aria-label="Categorías de productos">
    <div class="mm-v4-category-rail__head"><strong>Categorías</strong><span>Explora el catálogo</span></div>
    <?php mm_nb_render_category_links('rail'); ?>
  </aside>
  <?php
}
remove_action('wp_footer', 'mm_nb_render_left_category_rail', 7);
add_action('wp_footer', 'mm_v4_render_left_category_rail', 7);
