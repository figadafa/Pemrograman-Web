import { PAGES } from './config.js';

export const getToken = () => localStorage.getItem('token');
export const getRole = () => localStorage.getItem('userRole');
export const currentUserId = () => localStorage.getItem('userId');
export const isLoggedIn = () => Boolean(getToken());
export const isCreator = () => isLoggedIn() && getRole() === 'creator';

export function saveSession(token, user) {
  localStorage.setItem('token', token);
  localStorage.setItem('userRole', user?.role ?? 'user');
  localStorage.setItem('userId', String(user?.id ?? ''));
}

export function clearSession() {
  ['token', 'userRole', 'userId'].forEach((key) => localStorage.removeItem(key));
}

export function redirectToLogin(reason = '') {
  const next = encodeURIComponent(location.pathname + location.search);
  const query = reason ? `?reason=${reason}&next=${next}` : `?next=${next}`;
  location.href = PAGES.login + query;
}

export function redirectToForbidden() {
  location.href = PAGES.forbidden;
}

// Guard halaman Creator Studio. Guest ke login, user ke halaman akses ditolak.
export function requireCreator() {
  if (!isLoggedIn()) {
    redirectToLogin();
    return false;
  }
  if (!isCreator()) {
    redirectToForbidden();
    return false;
  }
  return true;
}

// Dipanggil di catch setiap request. Return true jika halaman harus berhenti.
export function handleAuthError(err) {
  if (err?.status === 401) {
    clearSession();
    redirectToLogin('expired');
    return true;
  }
  if (err?.status === 403) {
    redirectToForbidden();
    return true;
  }
  return false;
}
