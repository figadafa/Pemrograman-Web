import { apiFetch } from '../js/api.js';
import { renderLayout } from '../js/layout.js';
import { PAGES } from '../js/config.js';
import { saveSession } from '../js/session.js';
import { setText, setBusy } from '../js/ui.js';

const $ = (id) => document.getElementById(id);
const params = new URLSearchParams(location.search);
const IDLE = 'Masuk ke FlipPlay';

renderLayout({ active: '' });

if (params.get('reason') === 'expired') {
  setText($('login-banner'), 'Sesi berakhir. Silakan masuk lagi.');
}

// Hanya izinkan redirect ke halaman di dalam frontend (mencegah open redirect).
function safeNext() {
  const next = params.get('next');
  return next && next.startsWith('/frontend/') ? next : PAGES.katalog;
}

$('login-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;
  const button = $('login-btn');
  setText($('login-error'), '');
  setBusy(button, true, 'Memproses...', IDLE);

  try {
    const result = await apiFetch('/auth/login', {
      method: 'POST',
      body: {
        email: form.elements.email.value.trim(),
        password: form.elements.password.value,
      },
    });
    saveSession(result.token, result.user);
    location.href = safeNext();
  } catch (err) {
    const message = err.status === 401
      ? 'Email atau password salah.'
      : err.data?.errors
        ? Object.values(err.data.errors).flat().join(' ')
        : err.message;
    setText($('login-error'), message);
    setBusy(button, false, 'Memproses...', IDLE);
  }
});

$('toggle-password-btn').addEventListener('click', () => {
  const input = $('login-password');
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  $('toggle-password-icon').textContent = show ? 'visibility_off' : 'visibility';
  $('toggle-password-btn').setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
});
