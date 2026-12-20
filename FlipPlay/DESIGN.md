# DESIGN.md — FlipPlay (Bauhaus)

Source: direction chosen for the Modul 6 demo. Visual language follows the Bauhaus
movement: primary colors, geometric shapes, a strict grid, and function first.
Scope: catalog, login, register, Creator Studio (list, add, edit, delete), and the
session and access states.

Status legend used in this file:
- **Decided**: chosen and should not change without a reason.
- **Proposed**: a concrete value to review. Change it only if the reason is written here.

---

## 1. Overview

FlipPlay is a digital media library. Covers are the main content, so the interface
stays plain and lets the covers and titles lead.

Principles:
1. **Function first.** Every shape and color has a job. If it does not help the user
   find, read, or act, remove it.
2. **One primary action per screen.** Only one red button per screen.
3. **Geometry supports content.** Shapes frame and separate. They never sit behind body text.
4. **Text and shape carry meaning together.** No status is shown by color alone.

## 2. Color

### 2.1 Tokens

| Token | Value | Status | Use |
|---|---|---|---|
| `--color-red` | `#D62828` | Decided | Primary action (one per screen), form error border |
| `--color-yellow` | `#F7B538` | Decided | Secondary action, Creator badge, warning banner |
| `--color-blue` | `#1D3C8C` | Decided | Destructive action (Hapus), User badge, access denied shape |
| `--color-ink` | `#000000` | Decided | All text, borders, shadows (none used), dividers |
| `--color-paper` | `#FFFFFF` | Decided | Cards, inputs, dialog |
| `--color-canvas` | `#F5F1E8` | Proposed | Page background (warm off-white, softer than pure white) |

### 2.2 Why destructive is blue

Red is reserved for the one primary action on each screen. Using red for Hapus would
put two red actions on the same card. Blue marks Hapus as a different kind of action,
and the confirmation dialog states the consequence in words, so the color is not the only signal.

### 2.3 Color rules

- At most three colors from the palette on one screen, plus ink, paper, and canvas.
- The same role always uses the same color. Red is never used as decoration.
- Hover darkens the background by about 10%. Focus uses a 3px blue outline (see §6).
- Disabled elements use 40% opacity and a dashed border.

### 2.4 Contrast (checked by calculation)

| Pair | Ratio | Target |
|---|---|---|
| Black `#000000` on yellow `#F7B538` | ~11.6:1 | AA for all text |
| White `#FFFFFF` on red `#D62828` | ~5.0:1 | AA for text 16px and up |
| White `#FFFFFF` on blue `#1D3C8C` | ~10:1 | AA for all text |
| Black `#000000` on canvas `#F5F1E8` | ~18.6:1 | AA for all text |
| Red `#D62828` text on white `#FFFFFF` | ~5.0:1 | AA for error text |

Verify the final rendered colors in the browser before the demo.

## 3. Typography

Font: **Archivo** (Google Fonts), weights 400, 600, 800, and 900.

| Role | Size / line height | Weight | Case | Use |
|---|---|---|---|---|
| Page title | 40 / 48 | 900 | UPPERCASE | "KATALOG", "CREATOR STUDIO", "MASUK" |
| Section heading | 28 / 34 | 800 | UPPERCASE | "TAMBAH KONTEN", dialog title |
| Card title | 20 / 26 | 700 | Sentence case | Media title in cards and rows |
| Body | 16 / 24 | 400 | Sentence case | Descriptions, helper text |
| Label | 14 / 20 | 600 | Sentence case | Input labels, badges |
| Caption | 13 / 18 | 400 | Sentence case | Creator, year, page counter |
| Button | 15 / 20 | 700 | UPPERCASE | All buttons |

Rules:
- UPPERCASE only for page titles, section headings, and button labels. Never for body text or
  long messages.
- Numbers (year, page counter, volume, chapter) use `font-variant-numeric: tabular-nums`.
- Maximum line length for body text is about 70 characters.
- No italics, no mixing colors inside a word, no underline except for text links.

## 4. Shape, Grid, and Spacing

### 4.1 Grid

- Desktop: 12 columns, gutter 24px, content max width 1040px, centered.
- Tablet: 8 columns, gutter 20px.
- Mobile: 4 columns, gutter 16px. Cards and forms stack to one column.
- Catalog cards: 3 columns on desktop, 2 on tablet, 1 on mobile.

### 4.2 Spacing scale

4, 8, 12, 16, 24, 32, 48. Use only these values.

### 4.3 Geometric shapes

- Allowed shapes: circle, square, triangle, and half-circle. Build them from CSS or inline SVG.
- Only colors from §2.1.
- Maximum two decorative shapes per screen.
- Place shapes in corners, next to page titles, or as dividers. Never behind body text or inputs.
- Decorative shapes are marked `aria-hidden="true"`.
- Missing cover images use a fallback block: a blue square with a yellow circle, so every card has an image area.

### 4.4 Borders and depth

- All cards, inputs, buttons, and badges have a **2px solid black border**.
- **No shadows and no blur.** Depth comes from color blocks and shapes.
- Corners are square (0px radius). The only exception is circular shapes and round badges.

## 5. Components

### 5.1 Buttons

| Variant | Background | Text | Use |
|---|---|---|---|
| Primary | Red | White | The one main action on a screen: Masuk, Daftar, Tambah Konten, Simpan, Cari |
| Secondary | Yellow | Black | Supporting action: Edit, Batal, Pilih file, Sebelumnya, Berikutnya |
| Destructive | Blue | White | Hapus, confirmation in the dialog |
| Text link | None | Black, underline 2px | Navigation inside text: "Belum punya akun? Daftar" |

Common rules:
- Minimum height 44px, horizontal padding 24px, vertical padding 12px.
- Hover: darken background by about 10%.
- Active (pressed): background darkens further and the button moves 2px down and right.
- Focus visible: 3px blue outline, 2px offset.
- Disabled: 40% opacity, dashed 2px border. While a request runs, the label changes
  (for example "Menyimpan...") and the button is disabled.

### 5.2 Inputs

- Height 44px, 2px black border, white background.
- Label above the input, always visible. Placeholder is never used as the label.
- Focus: border stays black, 3px blue outline.
- Error: border turns red (`#D62828`), and an error message appears below the field in red text.
  The message names the problem, for example "Judul media sudah ada".
- The error text is linked to the input with `aria-describedby`.

### 5.3 Media card (catalog)

- White background, 2px black border, square corners.
- Cover image area, 16:9, with the fallback block when there is no thumbnail.
- Below the cover: title (card title style), creator (caption), year (caption), and category badge.
- Whole card is clickable to open detail. Focus visible on the card.

### 5.4 Badges

- Rectangle with 2px black border and a text label. Shape is square or fully round, never rounded rectangle.
- **Creator**: yellow background, black text.
- **User**: blue background, white text.
- **Tersedia**: white background, black text.
- Category (Anime, Drama, Manga, Light Novel): white background, black text, square.
- Each badge always includes text. Color is never the only signal.

### 5.5 Upload area (Creator Studio)

- Dashed 2px black border, canvas background, minimum height 120px.
- Label "Cover atau gambar" above the area.
- Button "Pilih file" (secondary).
- Helper text: "JPG, PNG, atau WEBP, maks 10 MB".
- Selected file shows a preview with a 2px black border and the file name below.
- Errors (wrong type, too large) appear below the area in red text.

### 5.6 Banner

- Full width, 2px black bottom border.
- Warning (session expired): yellow background, black text.
- Error (general): red text on white, with a 2px red border.
- Success: white background, black text, with a square green-free check shape in blue.

### 5.7 Dialog (delete confirmation)

- Overlay: black at 60% opacity. No blur.
- Dialog: white, 2px black border, square corners, width up to 480px.
- Top bar: 8px blue strip.
- Text: "Hapus konten \"[judul]\"? Tindakan ini tidak bisa dibatalkan."
- Buttons: "Batal" (secondary) on the left, "Hapus" (destructive) on the right.
- Focus moves to the dialog when it opens. Escape closes it and returns focus to the trigger.

### 5.8 Loading state

- Three shapes in a row: circle, square, triangle, each 16px, pulsing in sequence.
- Text beside or below: "Memuat konten...".
- Shown on any screen that waits for data or a request.

### 5.9 Pagination

- Two secondary buttons, "Sebelumnya" and "Berikutnya", with a caption between them: "Halaman 1 dari 3".
- Disabled button at the first and last page.

## 6. Layout and Navigation

- **Header:** "FlipPlay" wordmark on the left (page title style, 28px), navigation on the right.
- **Navigation items:** "Katalog" (always), "Creator Studio" (only when role is creator),
  "Masuk" or "Keluar" depending on login state.
- **Mobile:** navigation moves below the wordmark as a row of text links. Each link has a
  44px tap area.
- **Page structure:** page title, then the main content, with one primary action near the top.
- Content max width 1040px on desktop, full width with 16px side padding on mobile.

## 7. Screens and Copy (Indonesian)

Every label, message, and button uses Indonesian. Key screens:

| Screen | Visible to | Primary action | Notes |
|---|---|---|---|
| Katalog | All | Cari | Search, grid of cards, pagination |
| Masuk | Guest | Masuk | Error: "Email atau password salah" |
| Daftar | Guest | Daftar | Field errors per input, success banner |
| Creator Studio (list) | Creator | Tambah Konten | Rows with Edit and Hapus |
| Form konten | Creator | Simpan | Field errors, upload area, Batal |
| Konfirmasi hapus | Creator | Hapus | Dialog from §5.7 |
| Sesi berakhir | Any | Masuk | Yellow banner, login form below |
| Akses ditolak | User, guest | Ke Katalog | Blue shape, "AKSES DITOLAK" |

Standard messages:
- Loading: "Memuat konten..."
- Empty catalog: "Belum ada konten."
- Load error: "Gagal memuat konten. Coba lagi."
- Session expired: "Sesi berakhir. Silakan masuk lagi."
- Access denied: "Halaman ini hanya untuk creator."
- Saved: "Konten berhasil disimpan."

## 8. Motion

- Press and hover transitions: 150ms, ease-out.
- Dialog open: 150ms fade of the overlay only. No movement.
- Loading shapes: pulse in sequence, 600ms per cycle.
- `prefers-reduced-motion: reduce` disables the loading pulse and the press movement.
  The loading text remains.

## 9. Accessibility

- Every input has a visible label. Placeholders are examples only.
- Focus is always visible (3px blue outline).
- Touch targets are at least 44px.
- Errors use `role="alert"` (or `aria-live="polite"` for non-urgent messages).
- Text contrast meets AA (see §2.4).
- Decorative shapes are `aria-hidden="true"`.
- Badges and states always include text.

## 10. Screen-to-API Mapping

| Screen | Endpoint | Auth | Role |
|---|---|---|---|
| Katalog | `GET /api/media?page=n&search=` | No | Any |
| Detail | `GET /api/media/{id}` | No | Any |
| Daftar | `POST /api/auth/register` | No | Guest |
| Masuk | `POST /api/auth/login` | No | Guest |
| Session check | `GET /api/auth/me` | Bearer | Any logged in |
| Keluar | `POST /api/auth/logout` | Bearer | Any logged in |
| Creator Studio (list) | `GET /api/creator/media` | Bearer | creator |
| Tambah konten | `POST /api/creator/media` (FormData) | Bearer | creator |
| Edit konten | `POST /api/creator/media/{id}` with `_method=PATCH` if a file is included, otherwise `PATCH` | Bearer | creator |
| Hapus konten | `DELETE /api/creator/media/{id}` | Bearer | creator |

## 11. Changes From the Previous Version

| Item | Previous (dark) | Now (Bauhaus) |
|---|---|---|
| Canvas | `#0A071B` dark | `#F5F1E8` warm off-white |
| Primary | Indigo `#4F46E5` | Red `#D62828` |
| Font | Inter | Archivo |
| Shape | Flat cards, no geometry | Geometric shapes, 2px black borders |
| Depth | Subtle surfaces | No shadows, flat color blocks |
| Destructive | Dark red | Blue, with confirmation |

The previous file is kept as `DESIGN-dark.md` for reference.