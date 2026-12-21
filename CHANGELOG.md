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

### Tahap 2: Kartu bersama, section beranda, 3D tilt, Lenis

- Komponen kartu bersama (`content-card`, `document-item`, `agenda-item`, `link-card`, `dynamic-card`, `app-card`, `section-heading`, `empty-state`, `faq-item`) dirapikan: skala tipografi dan `leading-*`, jarak `p-5`/`gap-*`, radius, meta `text-sm`, serta kontras teks memakai `primary-ink`/`on-primary`/`on-secondary` (bukan `text-white` di atas warna utama).
- `document-item` dan `agenda-item` kini responsif di 375px (tombol unduh turun baris), `link-card`/`dynamic-card`/`app-card` memakai judul 2 baris dan deskripsi `leading-relaxed`, `app-card` tidak lagi memakai `text-slate-400` untuk teks host.
- Section beranda utama dirapikan untuk 375px/768px/1280px: `hero`, `slider` (tanpa `backdrop-blur`, kontrol minimal 44px, dot `aria-current`), `contents`, `single_highlight` (`background_style`), `maklumat_pelayanan`, `documents`, `profile_video`, `media_gallery` (filter `photo`/`video`, arah marquee, overlay solid), `agenda`, `faq` (`show_toggle_all`), `card_info`, `card_grid`, `pranala` (`variant` `list`/`card`/`grid`/`strip`, `text_align`).
- Dukungan kolom sempit (`col_span < 8`) ditambahkan pada grid/komponen beranda agar tidak terjepit; `$inFooter` ditambahkan untuk `contents`, `documents`, `agenda`, dan `card_grid` (daftar ringkas `text-on-secondary`).
- Efek 3D tilt hover kartu opt-in lewat atribut `data-tilt-card` (vanilla JS + CSS, `requestAnimationFrame`, maks. 4°, highlight/shadow berbasis token `--color-primary`/`--color-secondary`, reset mulus saat `pointerleave`). Hanya aktif di `@media (hover: hover) and (pointer: fine)` dan nonaktif saat `prefers-reduced-motion: reduce`; tidak menangani klik/fokus sehingga navigasi keyboard dan tautan tetap normal. Dipasang pada kartu konten, dokumen, agenda, tautan, konten dinamis, aplikasi, kartu layanan, dan pranala.
- Smooth scroll memakai paket resmi `lenis` ^1.3.32 (terpasang 1.3.32) dengan `autoRaf: true`, `anchors: { offset: -80 }` untuk header sticky 64px, `respectReducedMotion: true`, dan opsi `prevent` untuk Customizer Tema (Shadow DOM `#wb-customizer-host`), dropdown, serta elemen ber-overflow scroll. `allowNestedScroll` tidak diaktifkan.
- Aturan CSS `lenis/dist/lenis.css` disalin ke `resources/theme.css` (tidak diimpor dari JS) dan `html.lenis { scroll-behavior: auto; }` ditambahkan agar tidak bentrok dengan `scroll-behavior: smooth`.
- Build ulang: `dist/theme.css`, `dist/theme.js` (30 kB, berisi Lenis), font self-host tetap di `dist/assets/`.

### Tahap 3A: Komponen bersama, section page builder/layanan, indeks fitur

- Komponen bersama `comments`, `faq-item`, `flash`, `org-tree-node`, `page-builder`, `page-header`, `person-card` dirapikan: hierarki heading, tipografi/leading, kontras token (`primary-ink`, `on-primary`), `break-words`, `min-w-0`, empty/answer kosong aman, dan `aria-current` breadcrumb; `org-tree-node` tidak lagi membuat tautan `#` saat slug kosong dan indentasi pohon menyusut di ponsel.
- Section `audio` (dukungan `layout_style` kartu/minimal + cabang footer `$inFooter`), `booking_methods` (kolom sempit vertikal, token tombol/ikon), `booking_tracking` (ditemukan di `views/sections/main/booking_tracking/`; label sr-only, form responsif, dan cabang footer `$inFooter`), `content_reference` dan `document_reference` (empty state, kolom sempit, meta aman), `geo_map` (hilangkan gradient, `data-tilt-card`, dukungan `columns`/`sort_by` judul), `guestbook_widget` (permukaan `surface-secondary`, tanpa gradient/`rounded-3xl`/`text-white`, QR `max-w-full`, cabang footer), `html_embed` (wrapper aman horizontal tanpa scroll halaman), `image` (dukungan `layout_orientation`, empty state, radius `xl`), `organization_structure`, `registered_applications`, serta `website_profile` horizontal/vertical (token `primary-ink`, `min-w-0`, `break-words`, border aksen).
- Indeks fitur `features/content`, `features/document`, `features/media` dirapikan: filter dengan `aria-current`, toolbar/search responsif yang mempertahankan query, form filter dokumen berlabel sr-only, folder dokumen tanpa kartu bersarang, `data-tilt-card` pada kartu media, fallback media tanpa tautan mati, judul kartu `h3`, dan grid mobile satu kolom.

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
