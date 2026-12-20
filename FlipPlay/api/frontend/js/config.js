// Satu tempat untuk alamat backend dan halaman. Ubah di sini jika alamat berubah.
export const API_BASE_URL = 'http://127.0.0.1:8000/api';

// Folder frontend dihitung dari lokasi file ini, jadi tidak tergantung root Live Server.
const FRONTEND_ROOT = new URL('../', import.meta.url).pathname;

export const PAGES = {
  katalog: `${FRONTEND_ROOT}katalog/Katalog.html`,
  koleksi: `${FRONTEND_ROOT}koleksi/Koleksi.html`,
  detail: `${FRONTEND_ROOT}detail-media/DetailMedia.html`,
  login: `${FRONTEND_ROOT}login/Login.html`,
  register: `${FRONTEND_ROOT}register/Register.html`,
  creator: `${FRONTEND_ROOT}creator-studio/CreatorStudio.html`,
  formKonten: `${FRONTEND_ROOT}form-konten/FormKonten.html`,
  forbidden: `${FRONTEND_ROOT}akses-ditolak/AksesDitolak.html`,
};
