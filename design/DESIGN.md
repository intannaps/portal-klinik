# Design System — STIKes Harmoni Medika (`portal-klinik`)

> Sumber: Proyek Stitch **portal-klinik** (`projects/7612692060021264674`), Design System `STIKes Harmoni Medika - Design System` (`assets/canvas_node_node_6001278396705552418`, versi 1).

## 1. Gambaran Umum

STIKes Harmoni Medika memadukan wibawa akademis dengan ketenangan layanan kesehatan modern. Antarmuka melayani calon mahasiswa, mahasiswa aktif, orang tua, mitra rumah sakit, serta editor dan administrator kampus dengan kejelasan informasi yang tinggi. Pendekatan **Corporate / Modern** dengan lapisan tonal lembut dan tipografi terstruktur menjaga informasi padat—seperti daftar lahan praktik klinik per program studi, pengumuman akademik, dan berita kampus—tetap mudah dipindai pada layar desktop (`1366px`) maupun ponsel (`360px`).

> **Catatan perbedaan dengan `docs/prompt-desain.md`:** Prompt awal meminta warna utama **biru tua**, namun design system aktual yang tersimpan di proyek Stitch `portal-klinik` menggunakan palet **Deep Rose Pink** (`#970046` / `#BE185D`) dengan aksen kuning emas (`#FDE68A` / `#422006`) untuk label kuota lahan praktik. Dokumen ini mengikuti token aktual dari Stitch.

---

## 2. Warna (*Colors*)

Palet berakar pada **Deep Rose Pink** (`#970046` / `#BE185D`), dipadukan dengan **Soft Berry** (`#9B3F5B`) dan **Blush Pink** (`#FE8FAC`) sebagai warna sekunder. Permukaan **Rose Mist** (`#FFF8F7`) menjaga keterbacaan jangka panjang tanpa silau.

### Penggunaan Utama
- **Primary:** Navigasi utama, tajuk hero, tombol aksi utama, dan tab filter aktif.
- **Secondary:** Aksen kesehatan/klinis, filter aktif program studi, dan indikator ketersediaan lahan praktik.
- **Gold Container:** Label kuota mahasiswa pada setiap kartu lahan praktik klinik (sesuai revisi desain).
- **Tertiary:** Status sukses / terverifikasi.
- **Surface & Containers:** Tingkatan permukaan (`surface-container-lowest` hingga `surface-container-highest`) untuk memisahkan kartu berita, daftar pengumuman, dan panel filter tanpa bayangan berat.

### Aksen Khusus (Kuota Lahan Praktik)

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `gold-container` | `#FDE68A` | Latar label/badge kuota lahan praktik |
| `on-gold-container` | `#422006` | Teks pada label/badge kuota lahan praktik |

### Mode Terang (*Light*)

| Token | Hex | Kegunaan / Pasangan |
| :--- | :--- | :--- |
| `primary` | `#970046` | Warna utama merek & CTA |
| `on-primary` | `#FFFFFF` | Teks/ikon di atas `primary` |
| `primary-container` | `#BE185D` | Hover primary & badge pengumuman resmi |
| `on-primary-container` | `#FFD5DD` | Teks di atas `primary-container` |
| `secondary` | `#9B3F5B` | Aksen klinis & tombol sekunder berikon |
| `on-secondary` | `#FFFFFF` | Teks di atas `secondary` |
| `secondary-container` | `#FE8FAC` | Latar badge status aktif |
| `on-secondary-container` | `#782440` | Teks di atas `secondary-container` |
| `tertiary` | `#005824` | Warna status positif |
| `on-tertiary` | `#FFFFFF` | Teks di atas `tertiary` |
| `tertiary-container` | `#007331` | Kontainer status positif |
| `on-tertiary-container` | `#95F5A3` | Teks di atas `tertiary-container` |
| `error` | `#BA1A1A` | Pesan/indikator error |
| `on-error` | `#FFFFFF` | Teks di atas `error` |
| `error-container` | `#FFDAD6` | Latar peringatan error |
| `on-error-container` | `#93000A` | Teks di atas `error-container` |
| `background` | `#FFF8F7` | Latar utama halaman (*Rose Mist*) |
| `on-background` | `#26181B` | Teks utama di atas latar halaman |
| `surface` | `#FFF8F7` | Permukaan dasar |
| `surface-dim` | `#EED4D8` | Permukaan redup |
| `surface-bright` | `#FFF8F7` | Permukaan terang |
| `surface-container-lowest` | `#FFFFFF` | Latar kartu konten, input, & tombol sekunder |
| `surface-container-low` | `#FFF0F2` | Latar panel filter & hover ringan |
| `surface-container` | `#FFE8EC` | Kontainer tingkat menengah |
| `surface-container-high` | `#FCE2E6` | Latar tombol disabled / elemen elevated |
| `surface-container-highest` | `#F7DCE0` | Kontainer kontras tertinggi |
| `on-surface` | `#26181B` | Teks judul & isi utama |
| `surface-variant` | `#FEDAE0` | Variasi permukaan |
| `on-surface-variant` | `#594046` | Teks sekunder, caption, & placeholder |
| `outline` | `#8D7075` | Garis tepi tegas |
| `outline-variant` | `#E0BEC4` | Garis tepi kartu, input, & pemisah (`1px`) |
| `inverse-surface` | `#3C2C30` | Permukaan terbalik (tooltip/snackbar) |
| `inverse-on-surface` | `#FFECEF` | Teks di atas `inverse-surface` |
| `inverse-primary` | `#FFB1C3` | Primary pada permukaan gelap |

### Mode Gelap (*Dark*)

| Token | Hex | Kegunaan / Pasangan |
| :--- | :--- | :--- |
| `primary` | `#FFB1C3` | Warna utama pada mode gelap |
| `on-primary` | `#66002D` | Teks di atas `primary` gelap |
| `primary-container` | `#BE185D` | Kontainer primary |
| `on-primary-container` | `#FFD5DD` | Teks di atas `primary-container` |
| `secondary` | `#FFB1C3` | Warna sekunder gelap |
| `on-secondary` | `#5F102E` | Teks di atas `secondary` gelap |
| `secondary-container` | `#7D2844` | Kontainer sekunder gelap |
| `on-secondary-container` | `#FF96B1` | Teks di atas `secondary-container` |
| `tertiary` | `#7CDB8C` | Warna status positif gelap |
| `on-tertiary` | `#003915` | Teks di atas `tertiary` gelap |
| `tertiary-container` | `#007331` | Kontainer status positif |
| `on-tertiary-container` | `#95F5A3` | Teks di atas `tertiary-container` |
| `error` | `#FFB4AB` | Error pada mode gelap |
| `on-error` | `#690005` | Teks di atas `error` gelap |
| `error-container` | `#93000A` | Kontainer error gelap |
| `on-error-container` | `#FFDAD6` | Teks di atas `error-container` |
| `background` | `#1D1013` | Latar halaman gelap |
| `on-background` | `#F7DCE0` | Teks utama gelap |
| `surface` | `#1D1013` | Permukaan dasar gelap |
| `surface-dim` | `#1D1013` | Permukaan redup gelap |
| `surface-bright` | `#463538` | Permukaan terang gelap |
| `surface-container-lowest` | `#170A0E` | Kontainer paling rendah |
| `surface-container-low` | `#26181B` | Kontainer rendah |
| `surface-container` | `#2A1C1F` | Kontainer standar |
| `surface-container-high` | `#352629` | Kontainer tinggi |
| `surface-container-highest` | `#413034` | Kontainer tertinggi |
| `on-surface` | `#F7DCE0` | Teks di atas permukaan gelap |
| `surface-variant` | `#594046` | Variasi permukaan gelap |
| `on-surface-variant` | `#E0BEC4` | Teks sekunder gelap |
| `outline` | `#A8898F` | Garis tepi tegas gelap |
| `outline-variant` | `#594046` | Garis tepi halus gelap |
| `inverse-surface` | `#F7DCE0` | Permukaan terbalik gelap |
| `inverse-on-surface` | `#3C2C30` | Teks di atas `inverse-surface` |
| `inverse-primary` | `#B81059` | Primary terbalik |

---

## 3. Tipografi (*Typography*)

Tiga keluarga font digunakan secara konsisten:
- **Manrope** (`headline`): Judul terstruktur, display hero, dan heading kartu.
- **Instrument Sans** (`body` / `label`): Teks bacaan, deskripsi, tombol, input, dan lencana.
- **Fragment Mono** (`mono`): Kode program studi, akreditasi, tanggal numerik, dan metrik kuota (`tabular-nums`).

| Token | Font Family | Ukuran | Berat | Line Height | Letter Spacing |
| :--- | :--- | :---: | :---: | :---: | :---: |
| `display-lg` | Manrope | `44px` | `700` | `52px` | `-0.5px` |
| `display-lg-mobile` | Manrope | `30px` | `700` | `38px` | `-0.25px` |
| `headline-lg` | Manrope | `36px` | `700` | `44px` | `-0.25px` |
| `headline-lg-mobile` | Manrope | `26px` | `700` | `34px` | `-0.15px` |
| `headline-md` | Manrope | `28px` | `700` | `36px` | `0px` |
| `title-lg` | Manrope | `20px` | `600` | `28px` | `0px` |
| `title-md` | Manrope | `16px` | `600` | `24px` | `0px` |
| `body-lg` | Instrument Sans | `18px` | `400` | `28px` | `0px` |
| `body-md` | Instrument Sans | `16px` | `400` | `24px` | `0px` |
| `body-sm` | Instrument Sans | `14px` | `400` | `20px` | `0px` |
| `label-lg` | Instrument Sans | `14px` | `600` | `20px` | `0.1px` |
| `label-sm` | Instrument Sans | `12px` | `600` | `16px` | `0.25px` |
| `mono-sm` | Fragment Mono | `12px` | `400` | `16px` | `0px` |

### Strategi Bahasa & Format
- **Nada suara:** Resmi, hangat, informatif, dan lugas.
- **Kapitalisasi:** *Sentence case* untuk judul berita, deskripsi, dan tombol aksi; *Title Case* hanya untuk nama resmi program studi, rumah sakit mitra, dan jabatan pimpinan.
- **Terminologi:** Gunakan "Lahan Praktik Klinik", "Program Studi", dan "Pengumuman Akademik".
- **Label aksi:** Kata kerja jelas seperti "Cari Lahan Praktik", "Lihat Detail Prodi", dan "Baca Selengkapnya".
- **Angka & tanggal:** Format tanggal Indonesia (contoh: `23 Desember 2026`) dan `tabular-nums` untuk kuota serta tahun kerja sama.

---

## 4. Tata Letak, Jarak, Bentuk & Gerak

### Grid & Responsivitas
- **Desktop:** *Fixed-Max-Width Grid* **12 kolom**, lebar maksimal konten `1280px` di dalam viewport `1366px`.
- **Mobile (`360px`):** *Fluid Grid* **4 kolom**. Di bawah `768px`, grid multi-kolom menyusut menjadi satu kolom dan navigasi teratas beralih ke menu ringkas.

### Skala Jarak (*Spacing*)
Berbasis kelipatan `4px` / `8px`:

| Token | Nilai | Penggunaan Umum |
| :--- | :---: | :--- |
| `gutter-xs` | `4px` | Jarak judul–subjudul atau ikon kecil |
| `gutter-sm` | `8px` | Jarak ikon–teks tombol, antar chip filter |
| `gutter-md` | `16px` | Padding panel tab & jarak vertikal dalam kartu |
| `gutter-lg` | `24px` | Padding kartu & jarak antar kartu pada grid |
| `gutter-xl` | `32px` | Jarak antar blok konten besar |
| `page-margin` | `24px` | Margin horizontal halaman |
| `section` | `64px` | Jarak vertikal antar-seksi halaman |

### Sudut Membulat (*Border Radius*)
Bahasa bentuk **Soft Institutional**:

| Token | Nilai | Penggunaan |
| :--- | :---: | :--- |
| `sm` | `4px` | Elemen kecil / aksen sudut |
| `DEFAULT` | `8px` | Tombol dan kolom input |
| `md` | `12px` | Kartu berita, program studi, dan lahan praktik |
| `lg` | `16px` | Panel besar / modal |
| `xl` | `24px` | Wadah hero / sorotan |
| `full` | `9999px` | Chip filter program studi, badge, tombol ikon bulat |

### Elevasi & Kedalaman
- **Tonal Layers & Low-Contrast Outlines:** Kartu konten utama memakai `surface-container-lowest` (`#FFFFFF`) di atas latar `surface` (`#FFF8F7`) dengan border `1px` `outline-variant` (`#E0BEC4`).
- Panel melayang di atas hero (seperti bilah statistik cepat) memakai `shadow-sm` tanpa blur berlebihan.

### Gerak & Mikro-interaksi (*Motion*)

| Token | Durasi | Delay | Timing Function | Penggunaan |
| :--- | :---: | :---: | :--- | :--- |
| `state-change` | `100ms` | `0ms` | `ease-out` | Hover tombol & tab filter |
| `surface-enter` | `250ms` | `0ms` | `cubic-bezier(0.2, 0, 0, 1)` | Transisi slide hero & panel detail |
| `surface-exit` | `150ms` | `0ms` | `cubic-bezier(0.3, 0, 1, 1)` | Penutupan panel/overlay |

---

## 5. Komponen (*Components*)

Ikon menggunakan **Material Symbols Outlined**. Berikut komponen kanonis dari design system Stitch:

### 5.1 Badge (`badge`)
- **`badge-status`** (Status Aktif): Pill (`rounded-full px-3 py-1`), `bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm`. Contoh: `Aktif · Kuota Tersedia`.
- **`badge-primary`** (Pengumuman Resmi): Pill (`rounded-full px-3 py-1`), `bg-light-primary-container text-light-on-primary-container font-label text-label-sm`. Contoh: `Pengumuman Resmi`.
- **`badge-numeric`** (Angka/Kuota): Pill (`min-w-6 h-6 px-2 rounded-full`), `bg-light-primary text-light-on-primary font-mono text-mono-sm tabular-nums`. *(Catatan: Untuk label kuota di kartu lahan praktik, gunakan kombinasi warna `gold-container` `#FDE68A` dan teks `on-gold-container` `#422006` sesuai `docs/revisi-desain.md`.)*

### 5.2 Button (`button`)
- **`button-primary`**: `px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg`, hover `bg-light-primary-container`, focus ring `light-secondary`.
- **`button-secondary`**: `px-5 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg`, hover `bg-light-surface-container-low`.
- **`button-primary-disabled`**: `px-5 py-2.5 rounded bg-light-surface-container-high text-light-on-surface-variant opacity-70 cursor-not-allowed`.
- **`button-icon`**: `w-10 h-10 rounded-full bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant`, untuk kontrol slide/ikon tunggal.
- **`button-with-icon`**: `gap-gutter-sm px-5 py-2.5 rounded bg-light-secondary text-light-on-secondary`, hover `bg-light-primary` (ikon `material-symbols-outlined` ukuran `text-title-md` di sisi kiri label).

### 5.3 Card (`card`)
Semua varian kartu memakai `bg-light-surface-container-lowest border border-light-outline-variant rounded-md`.
- **`card-elevated`**: Kartu informasi statis (misalnya info rumah sakit/fasilitas), padding `p-gutter-lg`, heading `title-lg`, subjudul `body-sm`, isi `body-md`.
- **`card-action`**: Kartu dengan footer aksi (misalnya Program Studi), border atas pemisah `border-t border-light-outline-variant`, tautan aksi `label-lg text-light-secondary hover:text-light-primary` dengan ikon `arrow_forward`.
- **`card-interactive`**: Kartu klik seluruh area (`<a>`, misalnya daftar berita), hover border `hover:border-light-primary`, judul berubah ke `group-hover:text-light-primary`, tanggal memakai `font-mono text-mono-sm`.

### 5.4 Input Field (`input-field`)
- **`input-field-text`**: Label `label-lg`, input `px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant`, teks `body-md`, focus `border-light-primary ring-1 ring-light-primary`, teks bantuan opsional `body-sm text-light-on-surface-variant`.
- **`input-field-icon`**: Input pencarian dengan ikon `search` absolut di kiri (`left-3`) dan padding kiri `pl-10`.

### 5.5 Tabs / Filter Chips (`tabs`)
- **`tabs-horizontal`**: Daftar chip filter (`role="tablist"`), jarak `gap-gutter-sm`.
  - Aktif (`aria-selected="true"`): `px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg`.
  - Non-aktif: `px-4 py-2 rounded-full bg-light-surface-container-lowest text-light-on-surface-variant border border-light-outline-variant hover:border-light-primary hover:text-light-primary`.
  - Panel (`role="tabpanel"`): `mt-gutter-md p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant`.

---

## 6. Inventaris Layar Proyek Stitch (`portal-klinik`)

| No | Judul Layar | Ukuran (Desktop) | Screen ID | Status Ekspor HTML & Screenshot |
| :---: | :--- | :---: | :--- | :--- |
| 1 | Beranda Portal Publik — STIKes Harmoni Medika | `1366 × 4429` | `node_10317658648214995661` | Belum terunduh (koneksi `StitchMCP` terputus) |
| 2 | Berita, Pengumuman & Pencarian — STIKes Harmoni Medika | `1366 × 1485` | `node_11356202545552746068` | Belum terunduh (koneksi `StitchMCP` terputus) |
| 3 | Program Studi, Fasilitas & Lahan Praktik — STIKes Harmoni Medika | `1366 × 1972` | `node_2624641767835992393` | Belum terunduh (koneksi `StitchMCP` terputus) |
| 4 | Login Portal Admin & Editor — STIKes Harmoni Medika | `1366 × 1024` | `node_4585390722430776696` | Belum terunduh (koneksi `StitchMCP` terputus) |
| 5 | Dashboard Admin & CRUD Konten — STIKes Harmoni Medika | `1366 × 1024` | `node_3645267410650088068` | Belum terunduh (koneksi `StitchMCP` terputus) |

*Catatan: Dari metadata `list_screens`, kelima layar memiliki `htmlCode.name` (`projects/7612692060021264674/files/<screen_id>`) tetapi field `screenshot` bernilai kosong (`{}`).*
