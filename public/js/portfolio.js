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

  // Filtros de categorías (cliente + instantáneo)
  const filterBar = document.getElementById('filter-bar');
  const systemCards = document.querySelectorAll('[data-system-card]');
  const emptyFilterState = document.getElementById('empty-filter-state');

  if (filterBar && systemCards.length) {
    filterBar.addEventListener('click', (e) => {
      const btn = e.target.closest('.filter-btn');
      if (!btn) return;
      const filterSlug = btn.dataset.filter;

      filterBar.querySelectorAll('.filter-btn').forEach((b) => {
        const active = b.dataset.filter === filterSlug;
        b.className = active
          ? 'filter-btn rounded-lg bg-emerald-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 transition-colors'
          : 'filter-btn rounded-lg border border-slate-800 bg-slate-900/70 px-3.5 py-1.5 text-xs font-medium text-slate-300 hover:border-slate-700 transition-colors';
      });

      let visibleCount = 0;
      systemCards.forEach((card) => {
        const matches = filterSlug === 'all' || card.dataset.categorySlug === filterSlug;
        card.classList.toggle('system-card-hidden', !matches);
        if (matches) visibleCount++;
      });

      if (emptyFilterState) {
        emptyFilterState.classList.toggle('hidden', visibleCount > 0);
      }
    });
  }

  // Utilidades para modales
  function toggleModal(modalId, show) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.toggle('hidden', !show);
  }

  // Modal Agregar Sistema
  document.querySelectorAll('[data-open-add-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleModal('add-system-modal', true));
  });
  document.querySelectorAll('[data-close-add-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleModal('add-system-modal', false));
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

  document.querySelectorAll('[data-open-system-detail]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!detailModal) return;

      const systemId = btn.dataset.systemId || '';
      const title = btn.dataset.title || '';
      const category = btn.dataset.category || '';
      const status = btn.dataset.status || '';
      const description = btn.dataset.description || '';
      const demoUrl = btn.dataset.demoUrl || '';
      const repoUrl = btn.dataset.repoUrl || '';
      const coverUrl = btn.dataset.coverUrl || '';
      const deleteUrl = btn.dataset.deleteUrl || '';
      let tags = [];
      try {
        tags = JSON.parse(btn.dataset.tags || '[]');
      } catch (_) {
        tags = [];
      }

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

  // Cerrar modales al hacer clic fuera o con Escape
  ['detail-modal', 'add-system-modal', 'brand-modal'].forEach((id) => {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.addEventListener('click', (e) => {
      if (e.target === modal) toggleModal(id, false);
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      toggleModal('detail-modal', false);
      toggleModal('add-system-modal', false);
      toggleModal('brand-modal', false);
    }
  });

  // Inicializar iconos Lucide
  if (window.lucide) {
    lucide.createIcons();
  }
});
