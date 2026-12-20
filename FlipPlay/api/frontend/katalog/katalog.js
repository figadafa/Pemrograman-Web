import { apiFetch } from '../js/api.js';
import { renderLayout } from '../js/layout.js';
import { handleAuthError } from '../js/session.js';
import { setText, renderPagination, buildCard } from '../js/ui.js';

const $ = (id) => document.getElementById(id);
const state = { page: 1, search: '', category: '' };

renderLayout({ active: 'katalog' });

function updateFilterUI() {
  document.querySelectorAll('.category-filter-btn').forEach(btn => {
    if (btn.dataset.category === state.category) {
      btn.classList.add('bg-bauhaus-yellow', 'text-on-secondary');
      btn.classList.remove('bg-surface', 'text-on-surface');
    } else {
      btn.classList.remove('bg-bauhaus-yellow', 'text-on-secondary');
      btn.classList.add('bg-surface', 'text-on-surface');
    }
  });
}

function showState(name) {
  $('catalog-grid').hidden = name !== 'data';
  $('catalog-loading').hidden = name !== 'loading';
  $('catalog-empty').hidden = name !== 'empty';
  $('catalog-error').hidden = name !== 'error';
}

async function loadCatalog() {
  showState('loading');
  $('catalog-pagination').innerHTML = '';

  try {
    const params = new URLSearchParams({ page: state.page });
    if (state.search) params.set('search', state.search);
    if (state.category) params.set('category', state.category);

    const body = await apiFetch(`/media?${params}`);
    const items = body.data ?? [];

    $('catalog-grid').replaceChildren(...items.map(buildCard));

    if (items.length === 0) {
      showState('empty');
      return;
    }

    showState('data');
    renderPagination($('catalog-pagination'), body.meta, (page) => {
      state.page = page;
      loadCatalog();
    });
  } catch (err) {
    if (handleAuthError(err)) return;
    setText($('catalog-error-msg'), `Gagal memuat konten: ${err.message}`);
    showState('error');
  }
}

$('search-form').addEventListener('submit', (e) => {
  e.preventDefault();
  state.search = $('search-input').value.trim();
  state.page = 1;
  loadCatalog();
});

document.querySelectorAll('.category-filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    state.category = btn.dataset.category;
    state.page = 1;
    updateFilterUI();
    loadCatalog();
  });
});

$('reset-search-btn').addEventListener('click', () => {
  $('search-input').value = '';
  state.search = '';
  state.category = '';
  state.page = 1;
  updateFilterUI();
  loadCatalog();
});

$('retry-btn').addEventListener('click', loadCatalog);

loadCatalog();
