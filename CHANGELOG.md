# Changelog - Tema Starter

## [Unreleased]

### Tahap 1: Token warna/font, Header, Footer

- Token warna default DLHK: `primary #15803d`, `secondary #071f13`, `accent #a3e635`; warna dari pengaturan tema dinormalisasi dan warna tidak valid kembali ke default.
- Helper kontras PHP di `views/layouts/public.blade.php` menghitung `--theme-on-primary`, `--theme-on-secondary`, `--theme-on-accent`, dan `--theme-primary-ink` (WCAG) agar teks dan tombol tetap terbaca untuk warna utama terang maupun gelap.
- Font self-host Plus Jakarta Sans (heading, 500-800) dan Inter (body, 400-600) subset latin/latin-ext di `resources/fonts/`; Vite menyalinnya ke `dist/assets/` dan URL di `dist/theme.css` relatif.
- Dark mode dihapus; permukaan terang memakai `white`/`slate-50`/`section-muted`.
- Header solid berbasis token: `header_logo` (semua mode), `header_menu` (desktop + dropdown), `header_search` (`placeholder`, `button_text`), `header_button` (semua `button_variant`, `button_size`, `icon`, `target`), dan menu ponsel dengan toggle `aria-expanded`, Escape, klik luar, dan penutupan saat resize desktop.
- Footer solid berbasis token: `footer`, `quick_links`, dan widget `contact`, `social_media` (`columns`, `include_organization_profile`, platform profil/tambahan), `maps_embed` di `footer_col_1..3`; data kosong tidak merender blok kosong.
- Field tetap di `component_settings` dilengkapi mengikuti inventaris: `header_search.button_text`, `header_button.target`, `header_button.button_size`, `header_button.icon`. Tidak ada opsi variant baru.

### Catatan & proposal

- `surface_color` (krem DLHK) belum ditambahkan ke `settings_schema`; usulan bila krem resmi ingin dapat diatur dari customizer.
- Subset font dibatasi latin/latin-ext sesuai ketersediaan Google Fonts saat ini; aksara lain memakai fallback sistem.
- `social_media` di footer menerapkan `columns`; akun platform di luar lima kolom profil aplikasi (`instagram_url`, `facebook_url`, `twitter_url`, `youtube_url`, `website_url`) dapat dikirim lewat `links`.

- FAQ di kolom (col_span < 12) selalu vertikal, rata kiri, dengan tautan "Lihat semua FAQ".
- Katalog section mengikuti katalog widget Webuild: `running_text`, `page_content`, `comments` dihapus dari `sections`;
  alias `gallery_media`, `links`, `contact_info` diganti `media_gallery`, `pranala`, `contact`.
- View komentar dipindah ke `components/comments`.
- Setiap variant mencantumkan `configuration_key`; README menjelaskan pilihan variant dasar yang wajib ada.

## [1.0.0] - 2026-10-28

- Rilis inisial tema Starter.
