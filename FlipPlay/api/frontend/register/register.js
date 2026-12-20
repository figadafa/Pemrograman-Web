import { apiFetch } from '../js/api.js';
import { renderLayout } from '../js/layout.js';
import { setText, setBusy, showFieldErrors } from '../js/ui.js';

const $ = (id) => document.getElementById(id);
const IDLE = 'Daftar';

const FIELD_ERRORS = {
  name: $('err-nama'),
  email: $('err-email'),
  password: $('err-password'),
  password_confirmation: $('err-confirm'),
};

renderLayout({ active: '' });

$('register-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;
  const button = $('reg-submit-btn');

  Object.values(FIELD_ERRORS).forEach((el) => setText(el, ''));
  setText($('reg-error'), '');
  setText($('reg-success'), '');
  setBusy(button, true, 'Memproses...', IDLE);

  try {
    await apiFetch('/auth/register', {
      method: 'POST',
      body: {
        name: form.elements.name.value.trim(),
        email: form.elements.email.value.trim(),
        password: form.elements.password.value,
        password_confirmation: form.elements.password_confirmation.value,
      },
    });
    form.reset();
    setText($('reg-success'), 'Registrasi berhasil. Silakan masuk.');
  } catch (err) {
    if (err.status === 422) {
      showFieldErrors(err.data?.errors, FIELD_ERRORS, $('reg-error'));
    } else {
      setText($('reg-error'), err.message);
    }
  } finally {
    setBusy(button, false, 'Memproses...', IDLE);
  }
});
