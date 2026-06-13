(() => {
  const $ = (sel, root=document) => root.querySelector(sel);
  const $$ = (sel, root=document) => Array.from(root.querySelectorAll(sel));

  // Mobile menu
  const burger = $('[data-nb-burger]');
  const mobileNav = $('[data-nb-mobile]');
  if (burger && mobileNav) {
    burger.addEventListener('click', () => {
      const expanded = burger.getAttribute('aria-expanded') === 'true';
      burger.setAttribute('aria-expanded', (!expanded).toString());
      mobileNav.hidden = expanded;
      document.documentElement.classList.toggle('nb-menu-open', !expanded);
    });
  }

  // Day / Night mode with persistence
  const modeBtn = $('[data-nb-mode]');
  const applyMode = (mode) => {
    document.body.classList.remove('is-light','is-dark');
    document.body.classList.add(mode === 'dark' ? 'is-dark' : 'is-light');
    localStorage.setItem('nb_mode', mode);
  };
  const saved = localStorage.getItem('nb_mode');
  if (saved === 'dark' || saved === 'light') applyMode(saved);

  if (modeBtn) {
    modeBtn.addEventListener('click', () => {
      const isDark = document.body.classList.contains('is-dark');
      applyMode(isDark ? 'light' : 'dark');
    });
  }

  // WhatsApp link builder (dynamic per context)
  const buildWa = (text) => {
    const phone = (window.NEONBULK && NEONBULK.waPhone) ? NEONBULK.waPhone : '5215585940084';
    const base = 'https://api.whatsapp.com/send/?phone=' + encodeURIComponent(phone);
    const msg = encodeURIComponent(text || (window.NEONBULK && NEONBULK.waDefaultText) || 'Hola, necesito personalizar mi compra');
    return `${base}&text=${msg}&type=phone_number&app_absent=0`;
  };

  // Floating WhatsApp: enrich message depending on page
  const waFloat = $('[data-nb-wa]');
  if (waFloat) {
    try {
      let msg = (window.NEONBULK && NEONBULK.waDefaultText) || 'Hola, necesito personalizar mi compra';
      const body = document.body;

      // Product page
      const productTitle = $('.product .product_title');
      if (productTitle) {
        msg = `Hola, quiero cotizar al mayoreo: ${productTitle.textContent.trim()}. Link: ${location.href}`;
      }

      // Category page
      const catTitle = $('.woocommerce-products-header__title');
      if (!productTitle && catTitle) {
        msg = `Hola, quiero cotizar al mayoreo la categoría: ${catTitle.textContent.trim()}. Link: ${location.href}`;
      }

      // Search query
      const searchInput = $('#nb-s');
      if (!productTitle && !catTitle && searchInput && searchInput.value) {
        msg = `Hola, busqué "${searchInput.value.trim()}" y quiero cotizar al mayoreo. Link: ${location.href}`;
      }

      waFloat.setAttribute('href', buildWa(msg));
    } catch (e) {}
  }

  // Any element with data-nb-wa-link will open WhatsApp with its own message
  $$('[data-nb-wa-link]').forEach(a => {
    a.addEventListener('click', (ev) => {
      // Allow normal navigation with middle click etc; only enhance normal click
      if (ev.defaultPrevented || ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.button !== 0) return;
      const msg = a.getAttribute('data-nb-wa') || '';
      // If user clicks a "cotizar" styled element, open WhatsApp; otherwise allow navigation.
      if (a.classList.contains('nb-wa') || a.getAttribute('data-nb-wa-open') === '1') {
        ev.preventDefault();
        window.open(buildWa(msg), '_blank', 'noopener');
      }
    });
  });

  // Accessibility: close menu on ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && document.documentElement.classList.contains('nb-menu-open')) {
      burger?.click();
    }
  });

// Buy now on variable products: go to product page (handled by link already).
// For simple products, link already points to checkout with add-to-cart.


// ===== WhatsApp Cotizador Modal =====
const modal = document.getElementById('nb-wa-modal');
const openButtons = document.querySelectorAll('.nb-wa-open');
const closeEls = modal ? modal.querySelectorAll('[data-nb-modal-close]') : [];

const elImg = document.getElementById('nb-wa-img');
const elTitle = document.getElementById('nb-wa-title');
const inProduct = document.getElementById('nb-wa-product');
const inSku = document.getElementById('nb-wa-sku');
const inUrl = document.getElementById('nb-wa-url');

const inQty = document.getElementById('nb-wa-qty');
const inUnit = document.getElementById('nb-wa-unit');
const inName = document.getElementById('nb-wa-name');
const inCompany = document.getElementById('nb-wa-company');
const inCity = document.getElementById('nb-wa-city');
const inNotes = document.getElementById('nb-wa-notes');
const preview = document.getElementById('nb-wa-preview');
const form = document.getElementById('nb-wa-form');

const buildPreview = () => {
  if (!preview) return;
  const title = (inProduct?.value || '').trim();
  const sku = (inSku?.value || '').trim();
  const url = (inUrl?.value || '').trim();

  const qty = (inQty?.value || '1').trim();
  const unit = (inUnit?.value || 'cajas').trim();

  const name = (inName?.value || '').trim();
  const company = (inCompany?.value || '').trim();
  const city = (inCity?.value || '').trim();
  const notes = (inNotes?.value || '').trim();

  const lines = [];
  lines.push(`Hola, quiero comprar/cotizar al mayoreo: ${title}${sku ? ` (SKU: ${sku})` : ''}`);
  lines.push(`Cantidad: ${qty} ${unit}`);
  if (name) lines.push(`Nombre: ${name}`);
  if (company) lines.push(`Empresa: ${company}`);
  if (city) lines.push(`Ciudad: ${city}`);
  if (notes) lines.push(`Notas: ${notes}`);
  if (url) lines.push(`Link: ${url}`);

  preview.textContent = lines.join('\n');
  return preview.textContent;
};

const openModal = (btn) => {
  if (!modal) return;
  const title = btn.getAttribute('data-nb-title') || '';
  const sku = btn.getAttribute('data-nb-sku') || '';
  const url = btn.getAttribute('data-nb-url') || location.href;
  const img = btn.getAttribute('data-nb-img') || '';

  if (elTitle) elTitle.textContent = 'Cotizar por WhatsApp';
  if (inProduct) inProduct.value = title;
  if (inSku) inSku.value = sku;
  if (inUrl) inUrl.value = url;
  if (elImg) {
    elImg.src = img;
    elImg.alt = title;
  }

  // reset user fields
  if (inQty) inQty.value = '1';
  if (inUnit) inUnit.value = 'cajas';
  if (inName) inName.value = '';
  if (inCompany) inCompany.value = '';
  if (inCity) inCity.value = '';
  if (inNotes) inNotes.value = '';

  modal.classList.add('is-open');
  modal.setAttribute('aria-hidden','false');
  document.documentElement.classList.add('nb-modal-open');
  buildPreview();
  setTimeout(() => inName?.focus(), 50);
};

const closeModal = () => {
  if (!modal) return;
  modal.classList.remove('is-open');
  modal.setAttribute('aria-hidden','true');
  document.documentElement.classList.remove('nb-modal-open');
};

openButtons.forEach(btn => {
  btn.addEventListener('click', () => openModal(btn));
});
closeEls.forEach(el => el.addEventListener('click', closeModal));

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && modal?.classList.contains('is-open')) closeModal();
});

[inQty, inUnit, inName, inCompany, inCity, inNotes].forEach(el => {
  el?.addEventListener('input', buildPreview);
  el?.addEventListener('change', buildPreview);
});

if (form) {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const msg = buildPreview() || (window.NEONBULK && NEONBULK.waDefaultText) || 'Hola, necesito personalizar mi compra';
    const url = buildWa(msg);
    window.open(url, '_blank', 'noopener');
    closeModal();
  });
}


// ===== Floating WhatsApp Cotizador (separado, no afecta fichas) =====
const floatBtn = document.querySelector('[data-nb-wa-float-open]');
const floatModal = document.getElementById('nb-wa-float-modal');
const floatCloseEls = floatModal ? floatModal.querySelectorAll('[data-nb-wa-float-close]') : [];

const fCat = document.getElementById('nb-wa-float-cat');
const fProd = document.getElementById('nb-wa-float-prod');
const fQty = document.getElementById('nb-wa-float-qty');
const fUnit = document.getElementById('nb-wa-float-unit');
const fName = document.getElementById('nb-wa-float-name');
const fCompany = document.getElementById('nb-wa-float-company');
const fCity = document.getElementById('nb-wa-float-city');
const fNotes = document.getElementById('nb-wa-float-notes');
const fPreview = document.getElementById('nb-wa-float-preview');
const fForm = document.getElementById('nb-wa-float-form');

const buildFloatPreview = () => {
  if (!fPreview) return '';
  const cat = (fCat?.value || '').trim();
  const prod = (fProd?.value || '').trim();
  const qty = (fQty?.value || '1').trim();
  const unit = (fUnit?.value || 'cajas').trim();
  const name = (fName?.value || '').trim();
  const company = (fCompany?.value || '').trim();
  const city = (fCity?.value || '').trim();
  const notes = (fNotes?.value || '').trim();

  const lines = [];
  lines.push(`Hola, necesito cotizar por WhatsApp: ${prod}`);
  if (cat) lines.push(`Categoría: ${cat}`);
  lines.push(`Cantidad: ${qty} ${unit}`);
  if (name) lines.push(`Nombre: ${name}`);
  if (company) lines.push(`Empresa: ${company}`);
  if (city) lines.push(`Ciudad: ${city}`);
  if (notes) lines.push(`Notas: ${notes}`);
  lines.push(`Sitio: ${location.href}`);

  fPreview.textContent = lines.join('\\n');
  return fPreview.textContent;
};

const openFloatModal = () => {
  if (!floatModal) return;
  floatModal.classList.add('is-open');
  floatModal.setAttribute('aria-hidden','false');
  document.documentElement.classList.add('nb-modal-open');

  if (fCat) fCat.value = '';
  if (fProd) fProd.value = '';
  if (fQty) fQty.value = '1';
  if (fUnit) fUnit.value = 'cajas';
  if (fName) fName.value = '';
  if (fCompany) fCompany.value = '';
  if (fCity) fCity.value = '';
  if (fNotes) fNotes.value = '';
  buildFloatPreview();
  setTimeout(() => (fCat || fProd || fName)?.focus(), 50);
};

const closeFloatModal = () => {
  if (!floatModal) return;
  floatModal.classList.remove('is-open');
  floatModal.setAttribute('aria-hidden','true');
  document.documentElement.classList.remove('nb-modal-open');
};

if (floatBtn) floatBtn.addEventListener('click', openFloatModal);
floatCloseEls.forEach(el => el.addEventListener('click', closeFloatModal));
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && floatModal?.classList.contains('is-open')) closeFloatModal();
});

[fCat, fProd, fQty, fUnit, fName, fCompany, fCity, fNotes].forEach(el => {
  el?.addEventListener('input', buildFloatPreview);
  el?.addEventListener('change', buildFloatPreview);
});

if (fForm) {
  fForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const msg = buildFloatPreview() || (window.NEONBULK && NEONBULK.waDefaultText) || 'Hola, necesito personalizar mi compra';
    const url = buildWa(msg); // uses phone from theme mods
    window.open(url, '_blank', 'noopener');
    closeFloatModal();
  });
}



// ===== Subtle reveal animations (3.1.0) =====
const revealTargets = [
  '.woocommerce div.product div.images',
  '.woocommerce div.product div.summary',
  '.woocommerce-tabs',
  '.woocommerce-products-header',
  '.page .entry-content',
  '.woocommerce ul.products li.product',
];
const nodes = [];
revealTargets.forEach(sel => document.querySelectorAll(sel).forEach(n => {
  n.classList.add('nb-reveal');
  nodes.push(n);
}));

if ('IntersectionObserver' in window) {
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('is-in');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.08 });
  nodes.forEach(n => io.observe(n));
} else {
  nodes.forEach(n => n.classList.add('is-in'));
}

})();


// ===== UX Pro Patch 3.2.5: live search + password visibility =====
(function(){
  const $$ = (sel, root=document) => Array.from(root.querySelectorAll(sel));
  const escapeHtml = (s='') => String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));
  const setupPasswordToggles = () => {
    $$('input[type="password"]').forEach((input) => {
      if (input.dataset.mmPasswordReady === '1') return;
      input.dataset.mmPasswordReady = '1';
      const wrap = document.createElement('span');
      wrap.className = 'mm-password-wrap';
      input.parentNode.insertBefore(wrap, input);
      wrap.appendChild(input);
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'mm-password-toggle';
      btn.setAttribute('aria-label', 'Mostrar contraseña');
      btn.innerHTML = '👁';
      wrap.appendChild(btn);
      btn.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
        btn.innerHTML = show ? '🙈' : '👁';
      });
    });
  };
  setupPasswordToggles();
  new MutationObserver(setupPasswordToggles).observe(document.documentElement, {childList:true, subtree:true});

  $$('[data-nb-live-search]').forEach((form) => {
    const input = form.querySelector('input[name="s"]');
    const box = form.querySelector('[data-nb-suggestions]');
    if (!input || !box || !window.MM_NB_PRO) return;
    let timer = null;
    let controller = null;
    const close = () => { box.hidden = true; box.innerHTML = ''; };
    const render = (items) => {
      if (!items || !items.length) { box.innerHTML = '<div class="nb-search-empty">Sin sugerencias. Presiona Enter para buscar en todo el catálogo.</div>'; box.hidden = false; return; }
      box.innerHTML = items.map(item => `<a class="nb-search-suggestion" href="${escapeHtml(item.url)}"><span>${item.image ? `<img src="${escapeHtml(item.image)}" alt="">` : '🔎'}</span><span><span class="nb-search-suggestion__type">${escapeHtml(item.type)}</span><span class="nb-search-suggestion__title">${escapeHtml(item.title)}</span></span><span class="nb-search-suggestion__meta">${escapeHtml(item.meta || '')}</span></a>`).join('');
      box.hidden = false;
    };
    input.addEventListener('input', () => {
      const term = input.value.trim();
      clearTimeout(timer);
      if (term.length < 2) { close(); return; }
      timer = setTimeout(async () => {
        try {
          if (controller) controller.abort();
          controller = new AbortController();
          const url = `${MM_NB_PRO.ajaxUrl}?action=mm_nb_search_suggestions&nonce=${encodeURIComponent(MM_NB_PRO.searchNonce)}&term=${encodeURIComponent(term)}`;
          const res = await fetch(url, {signal: controller.signal, credentials:'same-origin'});
          const json = await res.json();
          render(json && json.success ? json.data : []);
        } catch(e) {}
      }, 220);
    });
    document.addEventListener('click', (e) => { if (!form.contains(e.target)) close(); });
    input.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  });
})();


// UX Pro 3.2.7 — remove legacy category cards block from homepage/content.
(function(){
  function removeCategoryCardsSection(){
    const phrases = ['categorías más vendidas', 'categorias mas vendidas'];
    const heads = document.querySelectorAll('h1,h2,h3,h4,.nb-section__title,.wp-block-heading');
    heads.forEach((head) => {
      const txt = (head.textContent || '').trim().toLowerCase();
      if (!phrases.some(p => txt.includes(p))) return;
      const block = head.closest('.nb-section, section, .wp-block-group, .entry-content > div, .woocommerce, div');
      if (block) block.remove();
    });
    document.querySelectorAll('.nb-catgrid').forEach((grid) => {
      const block = grid.closest('.nb-section, section, .wp-block-group') || grid;
      block.remove();
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', removeCategoryCardsSection);
  } else {
    removeCategoryCardsSection();
  }
})();

// UX Pro 3.2.8 — eliminar de raíz el bloque comercial de tarjetas de categorías.
// Objetivo: que en Home/Tienda los productos aparezcan arriba; categorías solo en navegación lateral/menú.
(function(){
  function norm(txt){
    return (txt || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/\s+/g,' ').trim();
  }
  function countOpenCategoryLinks(node){
    if (!node || !node.querySelectorAll) return 0;
    let count = 0;
    node.querySelectorAll('a,button').forEach(function(el){
      if (norm(el.textContent).includes('abrir categoria')) count++;
    });
    return count;
  }
  function removeTopCategoryCardsSection(){
    var triggers = [];
    document.querySelectorAll('a,button').forEach(function(el){
      if (norm(el.textContent).includes('abrir categoria')) triggers.push(el);
    });

    triggers.forEach(function(trigger){
      var node = trigger.parentElement;
      var best = null;
      var steps = 0;
      while (node && node !== document.body && node.tagName !== 'MAIN' && steps < 10) {
        var txt = norm(node.textContent);
        var count = countOpenCategoryLinks(node);
        var looksLikeCardsBlock = count >= 2 && (
          txt.includes('ver todo') ||
          txt.includes('categorias mas vendidas') ||
          txt.includes('wallpanel') ||
          txt.includes('piso spc') ||
          txt.includes('piso pvc')
        );
        if (looksLikeCardsBlock) { best = node; }
        node = node.parentElement;
        steps++;
      }
      if (best && best.parentElement) best.remove();
    });

    document.querySelectorAll('.nb-catgrid,.nb-categories-grid,.nb-top-category-cards,.top-category-cards,.category-cards,.categorias-mas-vendidas').forEach(function(grid){
      var block = grid.closest('section,.nb-section,.wp-block-group,.entry-content > div,.nb-card') || grid;
      if (block && block !== document.body) block.remove();
    });

    document.querySelectorAll('h1,h2,h3,h4,h5,.wp-block-heading,.nb-section__title').forEach(function(head){
      var txt = norm(head.textContent);
      if (!txt.includes('categorias mas vendidas')) return;
      var block = head.closest('section,.nb-section,.wp-block-group,.entry-content > div,.nb-card') || head.parentElement;
      if (block && block !== document.body) block.remove();
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', removeTopCategoryCardsSection);
  } else {
    removeTopCategoryCardsSection();
  }
  window.addEventListener('load', function(){
    removeTopCategoryCardsSection();
    setTimeout(removeTopCategoryCardsSection, 350);
    setTimeout(removeTopCategoryCardsSection, 1000);
  });
})();
