import { PAGES } from './config.js';
import { apiFetch } from './api.js';
import { isLoggedIn, isCreator, getRole, clearSession } from './session.js';

const NAV_ACTIVE = 'bg-bauhaus-yellow text-on-secondary border-2 border-border px-gutter-md py-gutter-xs font-label text-label-lg uppercase';
const NAV_IDLE = 'bg-surface text-on-surface border-2 border-border px-gutter-md py-gutter-xs font-label text-label-lg uppercase transition-colors duration-state-change hover:bg-surface-variant';
const NAV_PRIMARY = 'bg-primary text-on-primary border-2 border-border px-gutter-md py-gutter-xs font-label text-label-lg uppercase transition-colors duration-state-change hover:bg-on-surface hover:text-surface';
const ROLE_CREATOR = 'inline-flex items-center bg-bauhaus-yellow text-on-secondary border-2 border-border px-gutter-sm py-gutter-xs font-label text-label-sm uppercase';
const ROLE_USER = 'inline-flex items-center bg-bauhaus-blue text-on-destructive border-2 border-border px-gutter-sm py-gutter-xs font-label text-label-sm uppercase';

const HEADER = `
<header class="w-full bg-surface border-b-2 border-border">
  <div class="w-full mx-auto px-gutter-md md:px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md" style="max-width: 1040px;">
    <a href="${PAGES.katalog}" class="inline-flex items-center gap-gutter-sm">
      <span class="inline-flex items-center" aria-hidden="true">
        <span class="w-4 h-4 rounded-full bg-bauhaus-red border-2 border-border"></span>
        <span class="w-4 h-4 bg-bauhaus-yellow border-2 border-border -ml-1"></span>
        <span class="w-4 h-4 bg-bauhaus-blue border-2 border-border -ml-1"></span>
      </span>
      <span class="font-headline text-headline-md uppercase tracking-tight text-on-surface">FlipPlay</span>
    </a>
    <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-gutter-sm md:gap-gutter-md">
      <a id="nav-katalog" href="${PAGES.katalog}">Katalog</a>
      <a id="nav-koleksi" href="${PAGES.koleksi}" hidden>Koleksi Saya</a>
      <a id="nav-creator" href="${PAGES.creator}" hidden>Creator Studio</a>
      <span id="nav-role" hidden></span>
      <a id="nav-login" href="${PAGES.login}">Login</a>
      <button id="nav-logout" type="button" hidden class="${NAV_IDLE} cursor-pointer">Logout</button>
    </nav>
  </div>
</header>`;

const FOOTER = `
<footer class="w-full bg-surface border-t-2 border-border mt-auto">
  <div class="w-full mx-auto px-gutter-md md:px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm" style="max-width: 1040px;">
    <span class="font-body text-body-md">FlipPlay — Perpustakaan Media Digital</span>
    <div class="flex items-center gap-gutter-xs" aria-hidden="true">
      <span class="w-3 h-3 rounded-full bg-bauhaus-red border-2 border-border"></span>
      <span class="w-3 h-3 bg-bauhaus-yellow border-2 border-border"></span>
      <span class="w-3 h-3 bg-bauhaus-blue border-2 border-border"></span>
    </div>
  </div>
</footer>`;

export function renderLayout({ active = '' } = {}) {
  document.getElementById('app-header').innerHTML = HEADER;
  document.getElementById('app-footer').innerHTML = FOOTER;

  const $ = (id) => document.getElementById(id);
  const loggedIn = isLoggedIn();
  const role = getRole();

  $('nav-katalog').className = active === 'katalog' ? NAV_ACTIVE : NAV_IDLE;
  $('nav-koleksi').className = active === 'koleksi' ? NAV_ACTIVE : NAV_IDLE;
  $('nav-koleksi').hidden = !loggedIn;
  $('nav-creator').className = active === 'creator' ? NAV_ACTIVE : NAV_IDLE;
  $('nav-creator').hidden = !isCreator();

  $('nav-role').hidden = !loggedIn;
  if (loggedIn) {
    $('nav-role').textContent = role === 'creator' ? 'Creator' : 'User';
    $('nav-role').className = role === 'creator' ? ROLE_CREATOR : ROLE_USER;
  }

  $('nav-login').className = NAV_PRIMARY;
  $('nav-login').hidden = loggedIn;
  $('nav-logout').hidden = !loggedIn;
  $('nav-logout').addEventListener('click', logout);
}

async function logout() {
  try {
    await apiFetch('/auth/logout', { method: 'POST' });
  } catch {
    // Sesi lokal tetap dihapus walaupun request logout gagal.
  }
  clearSession();
  location.href = PAGES.katalog;
}

