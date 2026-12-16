# Design System — Portal Universitas Lentera Khatulistiwa

Dokumen ini menjadi acuan visual dan sistem desain untuk portal web publik serta panel admin **Universitas Lentera Khatulistiwa**, diekstrak dari proyek Stitch **`portal-institusi`** (`projects/6791047704489494056`, Design System: *Lentera Khatulistiwa Academic*).

---

## 1. Gambaran Umum & Daftar Halaman

- **Nama Sistem Desain:** Lentera Khatulistiwa Academic
- **Gaya Visual:** Resmi, modern, bersih, dengan nuansa editorial akademik — mengutamakan wibawa institusi, hierarki tipografi yang tegas, ruang kosong lega, batas permukaan halus, dan aksen kuning emas secara terukur.
- **Target Desktop:** Lebar kanvas referensi `1280px`.

### Inventaris Halaman (`design/`)

| Halaman | ID Layar Stitch | Dimensi Referensi | Berkas HTML | Tangkapan Layar |
| :--- | :--- | :---: | :--- | :--- |
| Beranda Portal | `node_7846396210967158651` | `1280 × 4118` | `design/beranda-portal.html` | `design/beranda-portal.png` |
| Daftar & Detail Berita | `node_266301107393549729` | `1280 × 1612` | `design/daftar-dan-detail-berita.html` | `design/daftar-dan-detail-berita.png` |
| Login Admin | `node_17086579748428315348` | `1280 × 1024` | `design/login-admin.html` | `design/login-admin.png` |
| Dashboard Admin | `node_7310775429783568384` | `1280 × 1037` | `design/dashboard-admin.html` | `design/dashboard-admin.png` |
| Kelola Berita | `node_240660921323328652` | `1280 × 1368` | `design/kelola-berita.html` | `design/kelola-berita.png` |

---

## 2. Warna (Color System)

Palet utama berakar pada **Biru Tua** (`#00152A` / `#102A43`) sebagai representasi wibawa akademik dan ketenangan, dipadukan dengan **Kuning Emas** (`#FEC73F` / `#795900`) sebagai aksen kehormatan untuk penekanan CTA, lencana, dan status aktif.

### 2.1 Warna Aksen & Semantik (Global)

| Token Tailwind | Hex | Kegunaan |
| :--- | :--- | :--- |
| `gold-accent` | `#FEC73F` | Tombol aksen (CTA Admisi/Hero), item menu aktif sidebar, lencana akreditasi |
| `on-gold-accent` | `#261A00` | Teks dan ikon di atas `gold-accent` |
| `success` | `#166534` | Teks tren positif KPI, indikator berhasil |
| `on-success` | `#FFFFFF` | Teks di atas `success` |
| `success-container` | `#DCFCE7` | Latar lencana status `Terbit` / kategori `Beasiswa` |
| `on-success-container` | `#14532D` | Teks lencana di atas `success-container` |
| `warning` | `#B45309` | Indikator peringatan |
| `on-warning` | `#FFFFFF` | Teks di atas `warning` |
| `warning-container` | `#FEF3C7` | Latar lencana status `Draf` |
| `on-warning-container` | `#78350F` | Teks lencana di atas `warning-container` |

### 2.2 Palet Mode Terang (Light — Utama)

| Kelompok | Token Tailwind | Hex | Kegunaan |
| :--- | :--- | :--- | :--- |
| **Primary** | `light-primary` | `#00152A` | Top utility bar, sidebar admin, footer, tombol utama, judul utama |
| | `light-on-primary` | `#FFFFFF` | Teks utama di atas `light-primary` |
| | `light-primary-container` | `#102A43` | Hover tombol utama, hover menu sidebar, border gelap |
| | `light-on-primary-container` | `#E9F1FF` | Teks sekunder di atas latar biru tua (sidebar/footer/utility bar) |
| **Secondary** | `light-secondary` | `#795900` | Label kategori, subjudul penekanan, ikon aksen di latar terang |
| | `light-on-secondary` | `#FFFFFF` | Teks di atas `light-secondary` |
| | `light-secondary-container` | `#FEC73F` | Hover tombol aksen emas, kontainer aksen |
| | `light-on-secondary-container` | `#261A00` | Teks di atas `light-secondary-container` |
| **Tertiary** | `light-tertiary` | `#201100` | Aksen tersier gelap |
| | `light-on-tertiary` | `#FFFFFF` | Teks di atas `light-tertiary` |
| | `light-tertiary-container` | `#3B2400` | Kontainer tersier |
| | `light-on-tertiary-container` | `#FFEEDC` | Teks di atas `light-tertiary-container` |
| **Error** | `light-error` | `#BA1A1A` | Aksi hapus, pesan error validasi |
| | `light-on-error` | `#FFFFFF` | Teks di atas `light-error` |
| | `light-error-container` | `#FFDAD6` | Latar tombol ikon hapus, alert error |
| | `light-on-error-container` | `#93000A` | Teks/ikon di atas `light-error-container` |
| **Background & Surface** | `light-background` / `light-surface` | `#FAF9FB` | Latar dasar halaman publik & ruang kerja admin |
| | `light-on-background` / `light-on-surface` | `#1B1C1E` | Teks isi utama |
| | `light-surface-bright` / `light-surface-container-lowest` | `#FFFFFF` | Kartu konten, panel tabel, navbar, form, kartu login |
| | `light-surface-container-low` | `#F4F3F5` | Header tabel (`thead`), hover baris tabel, tombol ikon netral |
| | `light-surface-container` | `#EFEDF0` | Placeholder media, permukaan sekunder |
| | `light-surface-container-high` | `#E9E8EA` | Hover tombol ikon netral |
| | `light-surface-container-highest` | `#E3E2E4` | Permukaan elevasi tertinggi |
| | `light-surface-dim` | `#DBD9DC` | Permukaan redup |
| | `light-surface-variant` | `#E0E2EA` | Variasi permukaan netral |
| | `light-on-surface-variant` | `#43474D` | Teks deskripsi, metadata, placeholder, tautan tidak aktif |
| **Outline & Inverse** | `light-outline` | `#74777E` | Garis tepi kontras sedang |
| | `light-outline-variant` | `#C3C6CE` | Garis tepi halus kartu, tabel, input, dan divider (`1px`) |
| | `light-inverse-surface` | `#2F3032` | Tooltip / snackbar gelap |
| | `light-inverse-on-surface` | `#F2F0F3` | Teks di atas `light-inverse-surface` |
| | `light-inverse-primary` | `#B0C9E8` | Aksen primer pada permukaan gelap |

### 2.3 Palet Mode Gelap (Dark — Opsional / Token Tersedia)

| Token Tailwind | Hex | Token Tailwind | Hex |
| :--- | :--- | :--- | :--- |
| `dark-primary` | `#B0C9E8` | `dark-background` / `dark-surface` | `#121315` |
| `dark-on-primary` | `#19324B` | `dark-on-background` / `dark-on-surface` | `#E3E2E4` |
| `dark-primary-container` | `#102A43` | `dark-surface-container-lowest` | `#0D0E10` |
| `dark-on-primary-container` | `#E9F1FF` | `dark-surface-container-low` | `#1B1C1E` |
| `dark-secondary` | `#F5BE37` | `dark-surface-container` | `#1F2022` |
| `dark-on-secondary` | `#3F2E00` | `dark-surface-container-high` | `#292A2C` |
| `dark-secondary-container` | `#C89600` | `dark-surface-container-highest` | `#343537` |
| `dark-on-secondary-container` | `#261A00` | `dark-surface-bright` | `#38393B` |
| `dark-tertiary` | `#E8C08C` | `dark-surface-variant` / `dark-outline-variant` | `#43474D` |
| `dark-on-tertiary` | `#442B04` | `dark-on-surface-variant` | `#C3C6CE` |
| `dark-tertiary-container` | `#3B2400` | `dark-outline` | `#8D9198` |
| `dark-on-tertiary-container` | `#FFEEDC` | `dark-inverse-surface` | `#E3E2E4` |
| `dark-error` | `#FFB4AB` | `dark-inverse-on-surface` | `#2F3032` |
| `dark-on-error` | `#690005` | `dark-inverse-primary` | `#49607C` |
| `dark-error-container` | `#93000A` | `dark-on-error-container` | `#FFDAD6` |

---

## 3. Tipografi (Font)

Sistem tipografi memadukan serif editorial untuk tajuk berwibawa dan sans-serif bersih untuk antarmuka serta bacaan panjang.

### 3.1 Keluarga Font & Ikon (Google Fonts)

- **Display & Headline (`font-display`, `font-headline`):** `"Playfair", sans-serif` (weights: `600`, `700`)
- **Title, Body & Label (`font-title`, `font-body`, `font-label`):** `"Red Hat Text", sans-serif` (weights: `400`, `500`, `600`, `700`)
- **Monospace (`font-mono`):** `"Red Hat Mono", monospace` (weight: `500`) — untuk kode referensi, NIP/NIM, atau stempel waktu tabular
- **Ikon:** `Material Symbols Outlined` (`wght,FILL@100..700,0..1`)

```html
<link href="https://fonts.googleapis.com/css2?family=Playfair:wght@600;700&family=Red+Hat+Text:wght@400;500;600;700&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
```

### 3.2 Skala Tipografi

| Token Tailwind (`text-*`) | Font Family | Ukuran | Berat | Line Height | Letter Spacing | Penggunaan Umum |
| :--- | :--- | :---: | :---: | :---: | :---: | :--- |
| `display-lg` | Playfair | `48px` | `700` | `56px` | `-0.5px` | Judul utama Hero Beranda |
| `display-lg-mobile` | Playfair | `32px` | `700` | `38px` | `-0.25px` | Judul Hero layar kecil |
| `headline-lg` | Playfair | `36px` | `700` | `44px` | `-0.25px` | Judul halaman publik, angka KPI besar, judul detail berita |
| `headline-lg-mobile` | Playfair | `28px` | `700` | `34px` | `0px` | Judul halaman layar kecil |
| `headline-md` | Playfair | `28px` | `600` | `36px` | `0px` | Judul seksi beranda, judul halaman admin & login |
| `headline-sm` | Red Hat Text | `22px` | `600` | `28px` | `0px` | Sub-judul bagian / panel utama |
| `title-lg` | Red Hat Text | `20px` | `600` | `28px` | `0px` | Nama universitas di navbar, judul kartu berita & fakultas |
| `title-md` | Red Hat Text | `16px` | `600` | `24px` | `0.1px` | Judul kartu ringkas, judul panel tabel, pengumuman |
| `title-sm` | Red Hat Text | `14px` | `600` | `20px` | `0.1px` | Nama profil admin, judul item agenda |
| `body-lg` | Red Hat Text | `16px` | `400` | `26px` | `0px` | Paragraf isi berita, sambutan pimpinan, kutipan testimoni |
| `body-md` | Red Hat Text | `14px` | `400` | `22px` | `0.1px` | Ringkasan berita, teks tabel, input formulir, footer |
| `body-sm` | Red Hat Text | `12px` | `400` | `18px` | `0.2px` | Metadata tanggal, keterangan bantuan input, subjudul kecil |
| `label-lg` | Red Hat Text | `14px` | `600` | `20px` | `0.2px` | Teks tombol utama/sekunder, tautan navbar & sidebar |
| `label-md` | Red Hat Text | `12px` | `600` | `16px` | `0.3px` | Label formulir, header kolom tabel, lencana status, eyebrow |
| `label-sm` | Red Hat Text | `11px` | `600` | `16px` | `0.4px` | Label mikro, kategori huruf kapital kecil |
| `mono-sm` | Red Hat Mono | `12px` | `500` | `18px` | `0px` | Kode referensi, NIP/NIM, stempel waktu |

> **Catatan Angka:** Gunakan kelas utilitas `tabular-nums` pada seluruh metrik KPI, tanggal tabel, lencana angka, dan penomoran halaman.

---

## 4. Tata Letak, Jarak, Bentuk, Elevasi & Transisi

### 4.1 Pola Tata Letak

1. **Portal Publik (Beranda, Daftar & Detail Berita):**
   - **Fixed-Max-Width Container:** `max-w-7xl mx-auto px-8` (`1280px` maksimal, padding horizontal `32px` di desktop / `24px` di layar lebih kecil).
   - **Top Utility Bar** (`bg-light-primary`, `py-2`) + **Sticky Main Navbar** (`bg-light-surface-container-lowest`, `py-4`, `border-b border-light-outline-variant`).
   - **Footer Institusi** (`bg-light-primary`) dengan 3 kolom (Identitas Kampus, Sistem Informasi Kampus, Layanan & Administrasi) serta baris hak cipta.
2. **Halaman Autentikasi (Login Admin):**
   - Tata letak vertikal terpusat (`min-h-screen flex flex-col justify-between`), aksen garis biru tua di puncak layar, kartu login di tengah (`max-w-md`, `p-8`).
3. **Panel Admin (Dashboard Admin, Kelola Berita):**
   - **Persistent Sidebar + Fluid Workspace:** Sidebar tetap di kiri (`w-64` / `256px`, panduan token `~260px`, latar `bg-light-primary`) + area kerja fleksibel (`flex-1 min-w-0`) dengan topbar halaman (`px-8 py-4`) dan konten utama (`p-8 flex flex-col gap-8`).

### 4.2 Skala Jarak (Spacing)

Mengikuti kelipatan dasar `4px` / `8px`:

| Token Tailwind | Nilai | Kegunaan |
| :--- | :---: | :--- |
| `gutter-xs` | `4px` | Jarak elemen sangat rapat (label + subteks, ikon kecil) |
| `gutter-sm` | `8px` | Jarak internal badge/tombol (`gap-2`), jarak label-input (`gap-1.5`–`gap-2`) |
| `gutter-md` | `16px` | Padding kontrol toolbar, jarak antar item daftar/kartu rapat (`gap-4`) |
| `gutter-lg` | `24px` | Padding kartu standar (`p-6`), jarak kolom grid (`gap-6`) |
| `gutter-xl` | `32px` | Padding halaman utama (`px-8` / `p-8`), jarak antar blok utama (`gap-8`) |
| `page-margin` | `32px` | Margin horizontal tepi halaman desktop |
| `section` | `64px` | Jarak vertikal antar seksi utama pada Beranda (`py-16`) |

### 4.3 Skala Radius Sudut (Border Radius)

| Token Tailwind | Nilai | Kegunaan |
| :--- | :---: | :--- |
| `rounded-sm` | `4px` | Elemen mikro, kotak tanggal/tag kecil |
| `rounded` (`DEFAULT`) | `8px` | Tombol, input formulir, select, textarea, item menu sidebar, pagination |
| `rounded-md` | `12px` | Kartu berita, kartu KPI, kartu fakultas, panel tabel, kartu formulir, kartu login |
| `rounded-lg` | `16px` | Kontainer fitur besar / gambar hero / foto pimpinan |
| `rounded-xl` | `24px` | Panel sorotan dekoratif |
| `rounded-full` | `9999px` | Lencana status (pill), filter kategori, avatar inisial, indikator titik |

### 4.4 Elevasi & Kedalaman

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines**, bukan bayangan berat:
- Dasar halaman memakai `bg-light-surface` (`#FAF9FB`).
- Kartu, panel tabel, dan formulir memakai `bg-light-surface-container-lowest` (`#FFFFFF`) dengan `border border-light-outline-variant` (`1px solid #C3C6CE`).
- Bayangan halus (`shadow-sm` / `hover:shadow-md`) hanya dipakai untuk kartu interaktif saat *hover*, kartu berita terangkat, dan kartu login.

### 4.5 Gerakan & Transisi (Motion)

| Token | Durasi | Delay | Timing Function | Kegunaan |
| :--- | :---: | :---: | :--- | :--- |
| `state-change` | `150ms` | `0ms` | `ease-out` | Perubahan warna/border tombol, tautan, input fokus, baris tabel |
| `surface-enter` | `300ms` | `0ms` | `cubic-bezier(0.2, 0, 0, 1)` | Perpindahan slide hero, kemunculan panel/modal |
| `surface-exit` | `200ms` | `0ms` | `cubic-bezier(0.3, 0, 1, 1)` | Penutupan panel/dialog |

---

## 5. Komponen Antarmuka

### 5.1 Button (`button-*`)

| Varian | ID Komponen | Kelas Utama Tailwind | Contoh Penggunaan |
| :--- | :--- | :--- | :--- |
| **Primary** | `button-primary` | `px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg` | *Simpan & Terbitkan*, *Masuk ke Dashboard* |
| **Secondary** | `button-secondary` | `px-5 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-container-low font-label text-label-lg` | *Simpan Draf*, *Lihat Portal Publik*, *Pratinjau Portal* |
| **Accent (Gold)** | `button-accent` | `px-5 py-2.5 rounded bg-gold-accent text-on-gold-accent hover:bg-light-secondary-container font-label text-label-lg` | *Admisi 2027*, *Jelajahi Program Studi* |
| **With Icon** | `button-with-icon` | Sama seperti Primary/Secondary + `inline-flex items-center gap-2` & ikon `18px`–`20px` | *+ Tambah Berita Baru* |
| **Icon Only (Neutral)** | `button-icon` | `w-9 h-9 rounded bg-light-surface-container-low text-light-primary hover:bg-light-surface-container-high` | Tombol aksi *Edit* pada tabel |
| **Icon Only (Danger)** | — | `w-9 h-9 rounded bg-light-error-container text-light-on-error-container hover:bg-light-error hover:text-light-on-error` | Tombol aksi *Hapus* pada tabel |
| **Disabled** | `button-primary-disabled` | Tambahkan `disabled:opacity-50 disabled:cursor-not-allowed` | Tombol nonaktif |

### 5.2 Badge (`badge-*`)

| Varian | ID Komponen | Gaya Visual | Contoh |
| :--- | :--- | :--- | :--- |
| **Success** | `badge-success` | `px-2.5 py-1 rounded-full bg-success-container text-on-success-container text-label-md` | `Terbit`, `Beasiswa` |
| **Warning** | `badge-warning` | `px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container text-label-md` | `Draf` |
| **Gold / Status** | `badge-gold` | `px-3 py-1 rounded-full bg-gold-accent text-on-gold-accent text-label-md` | `Akreditasi Unggul`, `Mode Editor`, `Total: 237 Item` |
| **Numeric** | `badge-numeric` | `min-w-[24px] h-6 px-2 rounded-full bg-light-primary text-light-on-primary tabular-nums text-label-md` (atau `bg-light-primary-container text-gold-accent` pada sidebar gelap) | Penghitung jumlah berita (`24`) |
| **Dot** | `badge-dot` | `w-2.5 h-2.5 rounded-full bg-gold-accent` | Indikator aktivitas baru |

### 5.3 Card (`card-*`)

- **Elevated Card (`card-elevated`):** Kartu berita bergambar — `bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col`, media di atas, isi `p-6 flex flex-col gap-3` (meta kategori/tanggal `text-label-md text-light-secondary`, judul `text-title-lg text-light-primary`, ringkasan `text-body-md text-light-on-surface-variant`, tautan *Baca Selengkapnya*).
- **Action Card (`card-action`):** Kartu informasi dengan garis pemisah footer (`border-t border-light-outline-variant`) dan tautan aksi di kanan bawah.
- **Interactive Card (`card-interactive`):** Kartu klik penuh (Fakultas & Program Studi, item Daftar Berita Terkini) dengan `hover:border-light-primary hover:shadow-md transition-all duration-state-change`.
- **KPI Metric Card (Dashboard Admin):** `bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-2`, memuat label metrik, ikon di kanan atas, angka besar `font-headline text-headline-lg text-light-primary tabular-nums`, dan keterangan tren `text-body-sm`.

### 5.4 Input Field & Kontrol Formulir (`input-field-*`)

- **Text / Select / Date / Textarea (`input-field-text`):**
  - Wrapper: `flex flex-col gap-1.5`
  - Label: `font-label text-label-md text-light-on-surface`
  - Field: `w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change`
  - Hint/Error: `font-body text-body-sm text-light-on-surface-variant` (atau `text-light-error` saat gagal validasi)
- **Input dengan Ikon (`input-field-icon`):**
  - Wrapper relatif dengan ikon kiri `absolute left-3.5 text-[20px] text-light-on-surface-variant pointer-events-none` dan input `pl-10 pr-3.5`. Dipakai pada kolom pencarian berita, Email Institusi, dan Kata Sandi (dengan tombol toggle visibilitas di kanan).

### 5.5 Table & Pagination (`table-*`)

- **Standard Table (`table-standard` — Dashboard Admin):**
  - Kontainer: `bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden`
  - Header (`thead`): `bg-light-surface-container-low border-b border-light-outline-variant`, sel `px-5 py-3.5 font-label text-label-md text-light-primary`
  - Baris (`tbody`): `divide-y divide-light-outline-variant`, `hover:bg-light-surface-container-low transition-colors duration-state-change`, sel `px-5 py-4 text-body-md`
- **Interactive Table (`table-interactive` — Kelola Berita):**
  - Menambahkan toolbar atas (`p-4 border-b border-light-outline-variant`) berisi kolom pencarian + dropdown filter status + ringkasan jumlah item (`Menampilkan 1–4 dari 24 berita`), kolom aksi (Edit/Hapus), serta footer paginasi (`Halaman 1 dari 6` + tombol `Sebelumnya`, nomor halaman aktif `bg-light-primary text-light-on-primary`, dan `Berikutnya`).

### 5.6 Navigasi & Blok Struktur Khusus

- **Navbar Publik:** Terdiri dari *Top Institutional Utility Bar* (alamat, email humas, tautan Portal Akademik & Login Admin) dan *Sticky Main Navbar* (logo perisai SVG 48×48 + nama universitas & tagline, menu horizontal dengan penanda aktif `border-b-2 border-gold-accent`, tombol CTA `Admisi 2027`).
- **Hero Slider (Beranda):** Tinggi minimum `520px`, latar foto penuh + overlay gradien biru tua (`#00152A`), lencana `Terakreditasi Unggul BAN-PT`, judul `display-lg`, deskripsi singkat, 2 tombol CTA (emas + outline transparan), indikator dot di kiri bawah, serta tombol prev/next di kanan bawah.
- **Sidebar Admin:** Lebar tetap `w-64` (`256px`), latar `bg-light-primary`, berisi logo + judul *Panel Admin*, daftar navigasi vertikal (item aktif `bg-gold-accent text-on-gold-accent`, item lain `hover:bg-light-primary-container`), serta panel profil admin (avatar inisial lingkaran emas + nama + peran + tombol *Keluar Sesi*) di bagian bawah.
- **Filter Pill (Daftar Berita):** Tombol kapsul `rounded-full` — aktif memakai `bg-light-primary text-light-on-primary`, tidak aktif memakai `bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant`.

---

## 6. Strategi Konten & Nada Suara

- **Bahasa & Nada:** Bahasa Indonesia baku, resmi, informatif, dan akademis; hindari bahasa pemasaran yang berlebihan.
- **Kapitalisasi:** *Title Case* untuk judul bagian utama, judul halaman, dan nama program studi; *Sentence case* untuk paragraf, ringkasan berita, dan label bantuan formulir.
- **Label Aksi:** Kata kerja aktif dan jelas (*Baca Selengkapnya*, *Simpan & Terbitkan*, *Simpan Draf*, *Tambah Berita Baru*, *Masuk ke Dashboard*).
- **Format Tanggal & Angka:** Format tanggal Indonesia (`16 Desember 2026` / `15 Des 2026`), pemisah ribuan titik (`18.450`, `48.320`), dan `tabular-nums` pada angka metrik serta tabel.
