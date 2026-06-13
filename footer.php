<?php if (!defined('ABSPATH')) { exit; } ?>
</main>

<footer class="nb-footer">
  <div class="nb-footer__inner">
    <div class="nb-footer__cols">
      <div class="nb-footer__col">
        <div class="nb-footer__brand">
          <div class="nb-footer__logo nb-footer__logo--small">
            <?php if (has_custom_logo()) { the_custom_logo(); } else { echo esc_html(get_bloginfo('name')); } ?>
          </div>
          <p class="nb-muted"><?php esc_html_e('Ventas mayoristas · Cotiza en volumen · Atención rápida','mm-neonbulk-prostyle'); ?></p>
        </div>
      </div>

      <div class="nb-footer__col">
        <?php if (has_nav_menu('footer')) : ?>
          <h3 class="nb-h3"><?php esc_html_e('Enlaces','mm-neonbulk-prostyle'); ?></h3>
          <?php wp_nav_menu(array('theme_location'=>'footer','container'=>false,'menu_class'=>'nb-footer__menu')); ?>
        <?php endif; ?>
      </div>

      <div class="nb-footer__col">
        <?php if (is_active_sidebar('footer-1')) : ?>
          <?php dynamic_sidebar('footer-1'); ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="nb-footer__bottom">
      <span class="nb-muted">© <?php echo esc_html(date('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?></span>
      <span class="nb-muted"><?php esc_html_e('','mm-neonbulk-prostyle'); ?></span>
    </div>
  </div>
</footer>

<?php
// Floating WhatsApp (single global)
$default_text = get_theme_mod('neonbulk_whatsapp_default_text', 'Hola, necesito personalizar mi compra');
$wa = esc_url(neonbulk_whatsapp_url($default_text));
?>
<button class="nb-wa-float nb-wa-float--btn" type="button" aria-label="Comprar por WhatsApp" data-nb-wa-float-open>
  <span class="nb-wa-float__icon" aria-hidden="true">✆</span>
  <span class="nb-wa-float__text">Comprar por WhatsApp</span>
</button>


<!-- WhatsApp Cotizador Modal -->
<div class="nb-modal" id="nb-wa-modal" aria-hidden="true">
  <div class="nb-modal__backdrop" data-nb-modal-close></div>
  <div class="nb-modal__panel" role="dialog" aria-modal="true" aria-labelledby="nb-wa-title">
    <button class="nb-modal__close" type="button" aria-label="<?php esc_attr_e('Cerrar','mm-neonbulk-prostyle'); ?>" data-nb-modal-close>×</button>

    <div class="nb-modal__grid">
      <div class="nb-modal__left">
        <div class="nb-modal__imgwrap nb-card">
          <img id="nb-wa-img" src="" alt="" loading="lazy" />
        </div>
      </div>

      <div class="nb-modal__right">
        <h3 class="nb-h2" id="nb-wa-title"><?php esc_html_e('Comprar por WhatsApp','mm-neonbulk-prostyle'); ?></h3>
        <p class="nb-muted nb-modal__sub"><?php esc_html_e('Completa lo básico y abrimos WhatsApp con el mensaje listo.','mm-neonbulk-prostyle'); ?></p>

        <form class="nb-form" id="nb-wa-form">
          <input type="hidden" id="nb-wa-product" name="product" value="">
          <input type="hidden" id="nb-wa-sku" name="sku" value="">
          <input type="hidden" id="nb-wa-url" name="url" value="">

          <div class="nb-form__row">
            <label class="nb-label"><?php esc_html_e('Cantidad','mm-neonbulk-prostyle'); ?></label>
            <div class="nb-seg">
              <input class="nb-input nb-input--qty" type="number" min="1" step="1" value="1" id="nb-wa-qty" name="qty" required>
              <select class="nb-input nb-input--unit" id="nb-wa-unit" name="unit">
                <option value="cajas"><?php esc_html_e('cajas','mm-neonbulk-prostyle'); ?></option>
                <option value="m²"><?php esc_html_e('m²','mm-neonbulk-prostyle'); ?></option>
                <option value="piezas"><?php esc_html_e('piezas','mm-neonbulk-prostyle'); ?></option>
              </select>
            </div>
          </div>

          <div class="nb-form__row">
            <label class="nb-label"><?php esc_html_e('Nombre','mm-neonbulk-prostyle'); ?></label>
            <input class="nb-input" type="text" id="nb-wa-name" name="name" placeholder="<?php esc_attr_e('Tu nombre','mm-neonbulk-prostyle'); ?>" required>
          </div>

          <div class="nb-form__row nb-form__two">
            <div>
              <label class="nb-label"><?php esc_html_e('Empresa','mm-neonbulk-prostyle'); ?></label>
              <input class="nb-input" type="text" id="nb-wa-company" name="company" placeholder="<?php esc_attr_e('Opcional','mm-neonbulk-prostyle'); ?>">
            </div>
            <div>
              <label class="nb-label"><?php esc_html_e('Ciudad','mm-neonbulk-prostyle'); ?></label>
              <input class="nb-input" type="text" id="nb-wa-city" name="city" placeholder="<?php esc_attr_e('Ej: CDMX','mm-neonbulk-prostyle'); ?>">
            </div>
          </div>

          <div class="nb-form__row">
            <label class="nb-label"><?php esc_html_e('Notas','mm-neonbulk-prostyle'); ?></label>
            <textarea class="nb-input nb-textarea" id="nb-wa-notes" name="notes" rows="3" placeholder="<?php esc_attr_e('Color, modelo, envío, urgencia...','mm-neonbulk-prostyle'); ?>"></textarea>
          </div>

          <div class="nb-form__preview nb-card">
            <div class="nb-muted nb-form__previewtitle"><?php esc_html_e('Mensaje (preview)','mm-neonbulk-prostyle'); ?></div>
            <div id="nb-wa-preview" class="nb-form__previewtext"></div>
          </div>

          <div class="nb-form__actions">
            <button type="submit" class="nb-btn nb-btn--wa nb-btn--wa2"><?php esc_html_e('Abrir WhatsApp','mm-neonbulk-prostyle'); ?></button>
            <button type="button" class="nb-btn nb-btn--ghost" data-nb-modal-close><?php esc_html_e('Cancelar','mm-neonbulk-prostyle'); ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>



<!-- WhatsApp Cotizador (solo botón flotante) -->
<div class="nb-modal" id="nb-wa-float-modal" aria-hidden="true">
  <div class="nb-modal__backdrop" data-nb-wa-float-close></div>
  <div class="nb-modal__panel" role="dialog" aria-modal="true" aria-labelledby="nb-wa-float-title">
    <button class="nb-modal__close" type="button" aria-label="<?php esc_attr_e('Cerrar','mm-neonbulk-prostyle'); ?>" data-nb-wa-float-close>×</button>

    <div class="nb-modal__grid">
      <div class="nb-modal__left">
        <div class="nb-card nb-modal__imgwrap">
          <div class="nb-muted" style="font-weight:900;"><?php esc_html_e('Cotización rápida','mm-neonbulk-prostyle'); ?></div>
          <div class="nb-muted" style="margin-top:6px;"><?php esc_html_e('Selecciona lo que te interesa y te abrimos WhatsApp con el mensaje listo.','mm-neonbulk-prostyle'); ?></div>
        </div>
      </div>

      <div class="nb-modal__right">
        <h3 class="nb-h2" id="nb-wa-float-title"><?php esc_html_e('Comprar por WhatsApp','mm-neonbulk-prostyle'); ?></h3>

        <form class="nb-form" id="nb-wa-float-form">
          <div class="nb-form__row nb-form__two">
            <div>
              <label class="nb-label"><?php esc_html_e('Categoría','mm-neonbulk-prostyle'); ?></label>
              <select class="nb-input" id="nb-wa-float-cat" name="category" required>
                <option value=""><?php esc_html_e('Selecciona una categoría','mm-neonbulk-prostyle'); ?></option>
                <option value="Wallpanel">Wallpanel</option>
                <option value="Piso SPC">Piso SPC</option>
                <option value="Piso PVC autoadhesivo">Piso PVC autoadhesivo</option>
                <option value="Piso plegable">Piso plegable</option>
                <option value="Mosaico de vidrio autoadherible">Mosaico de vidrio</option>
                <option value="Bocinas">Bocinas</option>
                <option value="Audífonos">Audífonos</option>
              </select>
            </div>
            <div>
              <label class="nb-label"><?php esc_html_e('Producto / SKU','mm-neonbulk-prostyle'); ?></label>
              <input class="nb-input" type="text" id="nb-wa-float-prod" name="prod" placeholder="<?php esc_attr_e('Ej: BM-Z159-1191','mm-neonbulk-prostyle'); ?>" required>
            </div>
          </div>

          <div class="nb-form__row">
            <label class="nb-label"><?php esc_html_e('Cantidad','mm-neonbulk-prostyle'); ?></label>
            <div class="nb-seg">
              <input class="nb-input nb-input--qty" type="number" min="1" step="1" value="1" id="nb-wa-float-qty" required>
              <select class="nb-input nb-input--unit" id="nb-wa-float-unit">
                <option value="cajas"><?php esc_html_e('cajas','mm-neonbulk-prostyle'); ?></option>
                <option value="m²"><?php esc_html_e('m²','mm-neonbulk-prostyle'); ?></option>
                <option value="piezas"><?php esc_html_e('piezas','mm-neonbulk-prostyle'); ?></option>
              </select>
            </div>
          </div>

          <div class="nb-form__row">
            <label class="nb-label"><?php esc_html_e('Nombre','mm-neonbulk-prostyle'); ?></label>
            <input class="nb-input" type="text" id="nb-wa-float-name" placeholder="<?php esc_attr_e('Tu nombre','mm-neonbulk-prostyle'); ?>" required>
          </div>

          <div class="nb-form__row nb-form__two">
            <div>
              <label class="nb-label"><?php esc_html_e('Empresa','mm-neonbulk-prostyle'); ?></label>
              <input class="nb-input" type="text" id="nb-wa-float-company" placeholder="<?php esc_attr_e('Opcional','mm-neonbulk-prostyle'); ?>">
            </div>
            <div>
              <label class="nb-label"><?php esc_html_e('Ciudad','mm-neonbulk-prostyle'); ?></label>
              <input class="nb-input" type="text" id="nb-wa-float-city" placeholder="<?php esc_attr_e('Ej: CDMX','mm-neonbulk-prostyle'); ?>">
            </div>
          </div>

          <div class="nb-form__row">
            <label class="nb-label"><?php esc_html_e('Notas','mm-neonbulk-prostyle'); ?></label>
            <textarea class="nb-input nb-textarea" id="nb-wa-float-notes" rows="3" placeholder="<?php esc_attr_e('Color, modelo, envío, urgencia...','mm-neonbulk-prostyle'); ?>"></textarea>
          </div>

          <div class="nb-form__preview nb-card">
            <div class="nb-muted nb-form__previewtitle"><?php esc_html_e('Mensaje (preview)','mm-neonbulk-prostyle'); ?></div>
            <div id="nb-wa-float-preview" class="nb-form__previewtext"></div>
          </div>

          <div class="nb-form__actions">
            <button type="submit" class="nb-btn nb-btn--wa nb-btn--wa2"><?php esc_html_e('Abrir WhatsApp','mm-neonbulk-prostyle'); ?></button>
            <button type="button" class="nb-btn nb-btn--ghost" data-nb-wa-float-close><?php esc_html_e('Cancelar','mm-neonbulk-prostyle'); ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Developed by Trafficker.com.mx | MM NeonBulk Pro Style Pack | Proprietary commercial theme -->
<?php wp_footer(); ?>
</body>
</html>
