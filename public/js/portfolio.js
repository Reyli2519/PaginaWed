document.addEventListener('DOMContentLoaded', () => {
  const toastEl = document.getElementById('toast');

  function showToast(message) {
    if (!toastEl || !message) return;
    toastEl.textContent = message;
    toastEl.classList.remove('hidden');
    clearTimeout(toastEl._timer);
    toastEl._timer = setTimeout(() => toastEl.classList.add('hidden'), 3000);
  }

  // Mostrar toast flash de Laravel si existe
  if (toastEl && toastEl.dataset.initialMessage) {
    showToast(toastEl.dataset.initialMessage);
  }

  // Copiar texto al portapapeles
  function fallbackCopy(text, label) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand('copy');
      showToast(`${label} copiado`);
    } catch (_) {
      showToast('No se pudo copiar automáticamente');
    }
    document.body.removeChild(ta);
  }

  document.querySelectorAll('.copy-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const value = btn.dataset.copyValue || '';
      const label = btn.dataset.copyLabel || 'Texto';
      if (!value) return;

      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard
          .writeText(value)
          .then(() => showToast(`${label} copiado`))
          .catch(() => fallbackCopy(value, label));
      } else {
        fallbackCopy(value, label);
      }
    });
  });

  // Menú móvil
  const mobileMenu = document.getElementById('mobile-menu');
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  if (mobileMenu && mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
      link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
    });
  }

  // Filtros de categorías, estado y búsqueda en tiempo real
  const filterBar = document.getElementById('filter-bar');
  const systemSearch = document.getElementById('system-search');
  const statusFilter = document.getElementById('status-filter');
  const visibleCountEl = document.getElementById('visible-systems-count');
  const resetFiltersBtn = document.getElementById('reset-catalog-filters');
  const systemCards = document.querySelectorAll('[data-system-card]');
  const emptyFilterState = document.getElementById('empty-filter-state');

  let activeCategorySlug = 'all';

  function applyCatalogFilters() {
    if (!systemCards.length) return;

    const query = (systemSearch?.value || '').trim().toLowerCase();
    const selectedStatus = statusFilter?.value || 'all';

    let visibleCount = 0;
    systemCards.forEach((card) => {
      const matchesCategory = activeCategorySlug === 'all' || card.dataset.categorySlug === activeCategorySlug;
      const matchesStatus = selectedStatus === 'all' || card.dataset.status === selectedStatus;
      const matchesQuery = !query || (card.dataset.searchText || '').includes(query);
      const matches = matchesCategory && matchesStatus && matchesQuery;

      card.classList.toggle('system-card-hidden', !matches);
      if (matches) visibleCount++;
    });

    if (visibleCountEl) {
      visibleCountEl.textContent = `${visibleCount} ${visibleCount === 1 ? 'sistema' : 'sistemas'}`;
    }

    if (emptyFilterState) {
      emptyFilterState.classList.toggle('hidden', visibleCount > 0);
    }
  }

  function setActiveCategoryButton(slug) {
    activeCategorySlug = slug;
    if (!filterBar) return;
    filterBar.querySelectorAll('.filter-btn').forEach((b) => {
      const active = b.dataset.filter === slug;
      b.className = active
        ? 'filter-btn rounded-lg bg-emerald-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 transition-colors'
        : 'filter-btn rounded-lg border border-slate-800 bg-slate-900/70 px-3.5 py-1.5 text-xs font-medium text-slate-300 hover:border-slate-700 transition-colors';
    });
  }

  if (filterBar && systemCards.length) {
    filterBar.addEventListener('click', (e) => {
      const btn = e.target.closest('.filter-btn');
      if (!btn) return;
      setActiveCategoryButton(btn.dataset.filter || 'all');
      applyCatalogFilters();
    });
  }

  if (systemSearch) {
    systemSearch.addEventListener('input', applyCatalogFilters);
  }

  if (statusFilter) {
    statusFilter.addEventListener('change', applyCatalogFilters);
  }

  if (resetFiltersBtn) {
    resetFiltersBtn.addEventListener('click', () => {
      if (systemSearch) systemSearch.value = '';
      if (statusFilter) statusFilter.value = 'all';
      setActiveCategoryButton('all');
      applyCatalogFilters();
    });
  }

  // Utilidades para modales
  const modalIds = ['detail-modal', 'add-system-modal', 'edit-system-modal', 'brand-modal'];

  function syncBodyScrollLock() {
    const anyOpen = modalIds.some((id) => {
      const el = document.getElementById(id);
      return el && !el.classList.contains('hidden');
    });
    document.body.classList.toggle('overflow-hidden', anyOpen);
  }

  function toggleModal(modalId, show) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.toggle('hidden', !show);
    syncBodyScrollLock();
  }

  // Reabrir automáticamente un modal si falló su validación en Laravel
  modalIds.forEach((id) => {
    const modal = document.getElementById(id);
    if (modal && modal.dataset.openOnLoad === '1') {
      toggleModal(id, true);
    }
  });

  // Modal Agregar Sistema
  document.querySelectorAll('[data-open-add-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleModal('add-system-modal', true));
  });
  document.querySelectorAll('[data-close-add-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleModal('add-system-modal', false));
  });

  // Modal Editar Sistema
  document.querySelectorAll('[data-close-edit-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleModal('edit-system-modal', false));
  });

  // Modal Personalizar Marca
  document.querySelectorAll('[data-open-brand-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleModal('brand-modal', true));
  });
  document.querySelectorAll('[data-close-brand-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleModal('brand-modal', false));
  });

  // Modal Detalle de Sistema
  const detailModal = document.getElementById('detail-modal');
  const modalCategory = document.getElementById('modal-category');
  const modalTitle = document.getElementById('modal-title');
  const modalDesc = document.getElementById('modal-desc');
  const modalTags = document.getElementById('modal-tags');
  const modalDemoLink = document.getElementById('modal-demo-link');
  const modalRepoLink = document.getElementById('modal-repo-link');
  const modalCoverWrap = document.getElementById('modal-cover-wrap');
  const modalCoverImg = document.getElementById('modal-cover-img');
  const deleteForm = document.getElementById('delete-system-form');
  const openEditBtn = document.getElementById('open-edit-system-btn');
  let activeSystemData = null;

  document.querySelectorAll('[data-open-system-detail]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!detailModal) return;

      const systemId = btn.dataset.systemId || '';
      const title = btn.dataset.title || '';
      const category = btn.dataset.category || '';
      const categoryId = btn.dataset.categoryId || '';
      const status = btn.dataset.status || '';
      const description = btn.dataset.description || '';
      const tagsCsv = btn.dataset.tagsCsv || '';
      const demoUrl = btn.dataset.demoUrl || '';
      const repoUrl = btn.dataset.repoUrl || '';
      const coverUrl = btn.dataset.coverUrl || '';
      const updateUrl = btn.dataset.updateUrl || '';
      const deleteUrl = btn.dataset.deleteUrl || '';
      let tags = [];
      try {
        tags = JSON.parse(btn.dataset.tags || '[]');
      } catch (_) {
        tags = [];
      }

      activeSystemData = {
        systemId,
        title,
        categoryId,
        status,
        description,
        tagsCsv,
        demoUrl,
        repoUrl,
        coverUrl,
        updateUrl,
      };

      modalCategory.textContent = `${category} · ${status}`;
      modalTitle.textContent = title;
      modalDesc.textContent = description;

      if (coverUrl && modalCoverWrap && modalCoverImg) {
        modalCoverImg.src = coverUrl;
        modalCoverImg.alt = title;
        modalCoverWrap.classList.remove('hidden');
      } else if (modalCoverWrap) {
        modalCoverWrap.classList.add('hidden');
      }

      modalTags.innerHTML = '';
      tags.forEach((tag) => {
        const span = document.createElement('span');
        span.className = 'rounded-md bg-slate-800 px-2.5 py-1 text-xs text-slate-200';
        span.textContent = tag;
        modalTags.appendChild(span);
      });

      if (demoUrl) {
        modalDemoLink.href = demoUrl;
        modalDemoLink.target = '_blank';
        modalDemoLink.textContent = 'Abrir demo';
        modalDemoLink.dataset.contactSystemId = '';
      } else if (repoUrl) {
        modalDemoLink.href = repoUrl;
        modalDemoLink.target = '_blank';
        modalDemoLink.textContent = 'Abrir repositorio';
        modalDemoLink.dataset.contactSystemId = '';
      } else {
        modalDemoLink.href = '#contacto';
        modalDemoLink.removeAttribute('target');
        modalDemoLink.textContent = 'Solicitar demo por contacto';
        modalDemoLink.dataset.contactSystemId = systemId;
      }

      if (modalRepoLink) {
        if (demoUrl && repoUrl) {
          modalRepoLink.href = repoUrl;
          modalRepoLink.classList.remove('hidden');
        } else {
          modalRepoLink.classList.add('hidden');
        }
      }

      if (deleteForm && deleteUrl) {
        deleteForm.action = deleteUrl;
      }

      toggleModal('detail-modal', true);
    });
  });

  document.querySelectorAll('[data-close-detail-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleModal('detail-modal', false));
  });

  if (modalDemoLink) {
    modalDemoLink.addEventListener('click', () => {
      if (modalDemoLink.getAttribute('href') === '#contacto') {
        const contactSelect = document.getElementById('system_project_id');
        if (contactSelect && modalDemoLink.dataset.contactSystemId) {
          contactSelect.value = modalDemoLink.dataset.contactSystemId;
        }
        toggleModal('detail-modal', false);
      }
    });
  }

  if (openEditBtn) {
    openEditBtn.addEventListener('click', () => {
      if (!activeSystemData || !activeSystemData.updateUrl) return;

      const editForm = document.getElementById('edit-system-form');
      const actionBackup = document.getElementById('edit-sys-action-backup');
      const titleInput = document.getElementById('edit-sys-title');
      const catSelect = document.getElementById('edit-sys-cat');
      const statusSelect = document.getElementById('edit-sys-status');
      const descInput = document.getElementById('edit-sys-desc');
      const tagsInput = document.getElementById('edit-sys-tags');
      const urlInput = document.getElementById('edit-sys-url');
      const repoInput = document.getElementById('edit-sys-repo');
      const removeCoverWrap = document.getElementById('edit-remove-cover-wrap');
      const removeCoverCheckbox = document.getElementById('edit-remove-cover');

      if (editForm) editForm.action = activeSystemData.updateUrl;
      if (actionBackup) actionBackup.value = activeSystemData.updateUrl;
      if (titleInput) titleInput.value = activeSystemData.title;
      if (catSelect) catSelect.value = activeSystemData.categoryId;
      if (statusSelect) statusSelect.value = activeSystemData.status;
      if (descInput) descInput.value = activeSystemData.description;
      if (tagsInput) tagsInput.value = activeSystemData.tagsCsv;
      if (urlInput) urlInput.value = activeSystemData.demoUrl;
      if (repoInput) repoInput.value = activeSystemData.repoUrl;
      if (removeCoverCheckbox) removeCoverCheckbox.checked = false;
      if (removeCoverWrap) {
        removeCoverWrap.classList.toggle('hidden', !activeSystemData.coverUrl);
        removeCoverWrap.classList.toggle('flex', Boolean(activeSystemData.coverUrl));
      }

      toggleModal('detail-modal', false);
      toggleModal('edit-system-modal', true);
    });
  }

  // Cerrar modales al hacer clic fuera o con Escape
  modalIds.forEach((id) => {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.addEventListener('click', (e) => {
      if (e.target === modal) toggleModal(id, false);
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      modalIds.forEach((id) => toggleModal(id, false));
    }
  });

  // Validación personalizada del formulario de contacto (sin tooltips HTML nativos)
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    const nameInput = document.getElementById('sender_name');
    const emailInput = document.getElementById('sender_email');
    const countrySelect = document.getElementById('country_code');
    const phoneInput = document.getElementById('sender_phone');
    const phoneGroup = contactForm.querySelector('[data-phone-group]');
    const messageInput = document.getElementById('message');
    const charCountEl = document.getElementById('message-char-count');

    function setFieldError(fieldName, errorMessage) {
      const errorEl = contactForm.querySelector(`[data-error-for="${fieldName}"]`);
      const targetEl = fieldName === 'sender_phone'
        ? phoneGroup
        : contactForm.querySelector(`[name="${fieldName}"]`);

      if (errorEl) {
        errorEl.textContent = errorMessage || '';
        errorEl.classList.toggle('hidden', !errorMessage);
      }

      if (targetEl) {
        targetEl.classList.toggle('border-rose-500/70', Boolean(errorMessage));
        targetEl.classList.toggle('border-slate-700', !errorMessage);
      }
    }

    function validateName() {
      const val = (nameInput?.value || '').trim();
      if (!val) {
        setFieldError('sender_name', 'Por favor indica tu nombre o empresa.');
        return false;
      }
      if (val.length < 2) {
        setFieldError('sender_name', 'El nombre debe tener al menos 2 caracteres.');
        return false;
      }
      if (!/^[\p{L}\p{N}\s.\-&',]+$/u.test(val)) {
        setFieldError('sender_name', 'El nombre contiene caracteres no permitidos.');
        return false;
      }
      setFieldError('sender_name', '');
      return true;
    }

    function validateEmail() {
      const val = (emailInput?.value || '').trim();
      if (!val) {
        setFieldError('sender_email', 'Por favor ingresa tu correo electrónico.');
        return false;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
        setFieldError('sender_email', 'Ingresa un correo electrónico válido (ej. nombre@empresa.com).');
        return false;
      }
      setFieldError('sender_email', '');
      return true;
    }

    function validatePhone() {
      const code = countrySelect?.value || '+58';
      let digits = (phoneInput?.value || '').replace(/\D+/g, '');

      if (!digits) {
        setFieldError('sender_phone', 'Por favor ingresa tu número de WhatsApp o teléfono.');
        return false;
      }

      if (code === '+58') {
        if (digits.startsWith('0')) digits = digits.slice(1);
        if (!/^(412|414|416|424|426|2\d{2})\d{7}$/.test(digits)) {
          setFieldError(
            'sender_phone',
            'Para Venezuela (+58), ingresa un número válido de 10 dígitos sin el 0 (ej. 4244969231) o 11 dígitos con 0.'
          );
          return false;
        }
      } else if (!/^\d{7,15}$/.test(digits)) {
        setFieldError('sender_phone', 'El teléfono debe contener solo números (entre 7 y 15 dígitos).');
        return false;
      }

      setFieldError('sender_phone', '');
      return true;
    }

    function validateMessage() {
      const val = (messageInput?.value || '').trim();
      if (!val) {
        setFieldError('message', 'Cuéntanos brevemente qué sistema necesitas.');
        return false;
      }
      if (val.length < 10) {
        setFieldError('message', 'Escribe al menos 10 caracteres para entender mejor tu proyecto.');
        return false;
      }
      if (val.length > 3000) {
        setFieldError('message', 'El mensaje no puede superar los 3000 caracteres.');
        return false;
      }
      setFieldError('message', '');
      return true;
    }

    function updateCharCount() {
      if (charCountEl && messageInput) {
        charCountEl.textContent = `${messageInput.value.length} / 3000`;
      }
    }

    if (phoneInput) {
      phoneInput.addEventListener('input', () => {
        // Permitir solo dígitos, espacios y guiones
        phoneInput.value = phoneInput.value.replace(/[^\d\s-]/g, '');
        if (!contactForm.querySelector('[data-error-for="sender_phone"]')?.classList.contains('hidden')) {
          validatePhone();
        }
      });
      phoneInput.addEventListener('blur', validatePhone);
    }

    if (countrySelect) {
      countrySelect.addEventListener('change', () => {
        if (phoneInput && phoneInput.value.trim()) validatePhone();
      });
    }

    if (nameInput) {
      nameInput.addEventListener('blur', validateName);
      nameInput.addEventListener('input', () => {
        if (!contactForm.querySelector('[data-error-for="sender_name"]')?.classList.contains('hidden')) {
          validateName();
        }
      });
    }

    if (emailInput) {
      emailInput.addEventListener('blur', validateEmail);
      emailInput.addEventListener('input', () => {
        if (!contactForm.querySelector('[data-error-for="sender_email"]')?.classList.contains('hidden')) {
          validateEmail();
        }
      });
    }

    if (messageInput) {
      updateCharCount();
      messageInput.addEventListener('input', () => {
        updateCharCount();
        if (!contactForm.querySelector('[data-error-for="message"]')?.classList.contains('hidden')) {
          validateMessage();
        }
      });
      messageInput.addEventListener('blur', validateMessage);
    }

    contactForm.addEventListener('submit', (e) => {
      const okName = validateName();
      const okEmail = validateEmail();
      const okPhone = validatePhone();
      const okMessage = validateMessage();

      if (!okName || !okEmail || !okPhone || !okMessage) {
        e.preventDefault();
        const firstInvalid = !okName
          ? nameInput
          : !okEmail
            ? emailInput
            : !okPhone
              ? phoneInput
              : messageInput;
        firstInvalid?.focus();
      }
    });
  }

  // Selector de moneda USD / Bs (BCV) en la sección de Planes
  const pricingToggle = document.getElementById('pricing-currency-toggle');
  if (pricingToggle) {
    pricingToggle.addEventListener('click', (e) => {
      const btn = e.target.closest('.pricing-curr-btn');
      if (!btn) return;
      const currency = btn.dataset.currency || 'USD';

      pricingToggle.querySelectorAll('.pricing-curr-btn').forEach((b) => {
        const active = b.dataset.currency === currency;
        b.className = active
          ? 'pricing-curr-btn rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-bold text-slate-950 transition-colors'
          : 'pricing-curr-btn rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 hover:text-white transition-colors';
      });

      document.querySelectorAll('[data-plan-price]').forEach((el) => {
        if (currency === 'VES') {
          el.textContent = `Bs. ${el.dataset.bs}`;
        } else {
          el.innerHTML = `$${el.dataset.usd} <span class="text-xs font-medium text-slate-400">USD</span>`;
        }
      });
    });
  }

  // Inicializar iconos Lucide
  if (window.lucide) {
    lucide.createIcons();
  }
});
