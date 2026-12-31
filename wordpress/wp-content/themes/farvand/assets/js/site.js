(() => {
  const body = document.body;
  const menuToggle = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('[data-mobile-menu]');

  if (menuToggle && menu) {
    const openLabel = menuToggle.dataset.openLabel || 'Open navigation menu';
    const closeLabel = menuToggle.dataset.closeLabel || 'Close navigation menu';

    const closeMenu = (restoreFocus = false) => {
      menuToggle.setAttribute('aria-expanded', 'false');
      menuToggle.setAttribute('aria-label', openLabel);
      menu.hidden = true;
      body.classList.remove('menu-is-open');
      if (restoreFocus) menuToggle.focus();
    };

    menuToggle.addEventListener('click', () => {
      const open = menuToggle.getAttribute('aria-expanded') === 'true';
      if (open) {
        closeMenu();
        return;
      }
      menuToggle.setAttribute('aria-expanded', 'true');
      menuToggle.setAttribute('aria-label', closeLabel);
      menu.hidden = false;
      body.classList.add('menu-is-open');
      menu.querySelector('a')?.focus();
    });

    menu.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => closeMenu());
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
        closeMenu(true);
      }
    });
  }

  const quoteKey = 'farvand_quote_list_v1';
  const quoteCount = document.querySelectorAll('[data-farvand-quote-count]');
  const currentNames = window.farvandTheme?.productNames || {};
  const allowedUnits = ['kg', 'cartons', 'metric_tons'];
  let quoteItems = [];

  try {
    const stored = JSON.parse(window.localStorage.getItem(quoteKey) || '[]');
    if (Array.isArray(stored)) {
      quoteItems = stored
        .filter((item) => item && typeof item.slug === 'string' && /^[a-z0-9-]{1,80}$/.test(item.slug))
        .slice(0, 12)
        .map((item) => ({
          slug: item.slug,
          name: currentNames[item.slug] || (typeof item.name === 'string' ? item.name.slice(0, 120) : item.slug),
          quantity: typeof item.quantity === 'string' || typeof item.quantity === 'number' ? String(item.quantity).slice(0, 20) : '',
          unit: allowedUnits.includes(item.unit) ? item.unit : 'kg',
        }));
    }
  } catch (_error) {
    quoteItems = [];
  }

  const saveQuoteItems = () => {
    try {
      window.localStorage.setItem(quoteKey, JSON.stringify(quoteItems));
    } catch (_error) {
      // The quote list remains usable for the current page if browser storage is unavailable.
    }

    quoteCount.forEach((node) => {
      node.textContent = String(quoteItems.length);
      node.hidden = quoteItems.length === 0;
    });
    renderQuoteForm();
  };

  document.querySelectorAll('[data-farvand-add-quote]').forEach((button) => {
    button.addEventListener('click', () => {
      const slug = button.dataset.slug || '';
      const name = currentNames[slug] || button.dataset.name || '';
      if (!slug || !name) return;

      if (!quoteItems.some((item) => item.slug === slug) && quoteItems.length < 12) {
        quoteItems.push({ slug, name, quantity: '', unit: 'kg' });
        saveQuoteItems();
      }

      const text = button.querySelector('[data-button-label]');
      const original = button.dataset.labelAdd || 'Add to quote list';
      button.classList.add('is-added');
      button.setAttribute('aria-live', 'polite');
      if (text) text.textContent = button.dataset.labelAdded || 'Added to your quote list';
      window.setTimeout(() => {
        button.classList.remove('is-added');
        if (text) text.textContent = original;
      }, 2200);
    });
  });

  function renderQuoteForm() {
    const root = document.querySelector('[data-farvand-quote-list]');
    if (!root) return;

    const empty = root.querySelector('[data-farvand-quote-empty]');
    const container = root.querySelector('[data-farvand-quote-items]');
    const hidden = root.querySelector('[data-farvand-quote-json]');
    if (!container || !hidden) return;

    if (empty) empty.hidden = quoteItems.length > 0;
    container.replaceChildren();

    const labels = {
      quantity: root.dataset.labelQuantity || 'Quantity',
      unit: root.dataset.labelUnit || 'Unit',
      remove: root.dataset.labelRemove || 'Remove',
      units: {
        kg: root.dataset.unitKg || 'kg',
        cartons: root.dataset.unitCartons || 'Cartons',
        metric_tons: root.dataset.unitMetricTons || 'Metric tons',
      },
    };

    quoteItems.forEach((item) => {
      const row = document.createElement('div');
      row.className = 'quote-list__row';

      const title = document.createElement('strong');
      title.textContent = currentNames[item.slug] || item.name || item.slug;

      const quantity = document.createElement('input');
      quantity.type = 'number';
      quantity.min = '0.01';
      quantity.max = '1000000';
      quantity.step = 'any';
      quantity.inputMode = 'decimal';
      quantity.required = true;
      quantity.value = item.quantity || '';
      quantity.setAttribute('aria-label', `${title.textContent} — ${labels.quantity}`);
      quantity.addEventListener('input', () => {
        item.quantity = quantity.value;
        hidden.value = JSON.stringify(quoteItems);
        try { window.localStorage.setItem(quoteKey, JSON.stringify(quoteItems)); } catch (_error) {}
      });

      const unit = document.createElement('select');
      unit.setAttribute('aria-label', `${title.textContent} — ${labels.unit}`);
      allowedUnits.forEach((value) => {
        const option = document.createElement('option');
        option.value = value;
        option.textContent = labels.units[value];
        option.selected = item.unit === value;
        unit.append(option);
      });
      unit.addEventListener('change', () => {
        item.unit = allowedUnits.includes(unit.value) ? unit.value : 'kg';
        hidden.value = JSON.stringify(quoteItems);
        try { window.localStorage.setItem(quoteKey, JSON.stringify(quoteItems)); } catch (_error) {}
      });

      const remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'quote-list__remove';
      remove.textContent = labels.remove;
      remove.setAttribute('aria-label', `${labels.remove}: ${title.textContent}`);
      remove.addEventListener('click', () => {
        quoteItems = quoteItems.filter((entry) => entry.slug !== item.slug);
        saveQuoteItems();
      });

      const product = document.createElement('div');
      product.className = 'quote-list__product';
      product.append(title, remove);

      const controls = document.createElement('div');
      controls.className = 'quote-list__controls';
      controls.append(quantity, unit);
      row.append(product, controls);
      container.append(row);
    });

    hidden.value = JSON.stringify(quoteItems);
  }

  saveQuoteItems();

  const status = new URLSearchParams(window.location.search).get('rfq');
  const notice = document.querySelector('[data-rfq-notice]');
  if (notice && status) {
    const sent = status === 'sent';
    notice.hidden = false;
    notice.textContent = sent ? notice.dataset.successText : notice.dataset.errorText;
    notice.classList.toggle('notice--success', sent);

    if (sent) {
      quoteItems = [];
      saveQuoteItems();
    }

    const cleanUrl = new URL(window.location.href);
    cleanUrl.searchParams.delete('rfq');
    window.history.replaceState({}, '', cleanUrl);
  }
})();
