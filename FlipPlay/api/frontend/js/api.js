import { API_BASE_URL } from './config.js';

export class ApiError extends Error {
  constructor(status, data, message) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.data = data;
  }
}

// Satu-satunya pintu untuk request ke backend.
export async function apiFetch(endpoint, { method = 'GET', body, headers = {} } = {}) {
  const finalHeaders = { Accept: 'application/json', ...headers };

  const token = localStorage.getItem('token');
  if (token) {
    finalHeaders.Authorization = `Bearer ${token}`;
  }

  const init = { method, headers: finalHeaders };
  if (body instanceof FormData) {
    init.body = body; // browser mengatur Content-Type multipart sendiri
  } else if (body !== undefined) {
    finalHeaders['Content-Type'] = 'application/json';
    init.body = JSON.stringify(body);
  }

  let response;
  try {
    response = await fetch(`${API_BASE_URL}${endpoint}`, init);
  } catch {
    throw new ApiError(0, null, 'Tidak bisa terhubung ke server. Pastikan php artisan serve berjalan.');
  }

  const data = await response.json().catch(() => null);

  // Token tidak valid atau kedaluwarsa: hapus sesi lokal (kecuali saat login itu sendiri).
  if (response.status === 401 && !endpoint.startsWith('/auth/login')) {
    localStorage.removeItem('token');
    localStorage.removeItem('userRole');
    localStorage.removeItem('userId');
  }

  if (!response.ok) {
    throw new ApiError(response.status, data, data?.message ?? `Permintaan gagal (${response.status})`);
  }

  return data;
}
