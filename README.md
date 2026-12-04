# RaffxyNest

RaffxyNest adalah website personal portfolio V1 untuk menampilkan project web development, Project Lab, Visual Works fotografi perkeretaapian, skill, journey, dan kontak.

## Tech Stack

- PHP Native
- HTML
- Tailwind CSS via CDN
- CSS custom
- JavaScript vanilla
- Data statis memakai PHP array

## Struktur Folder

```text
RaffxyNest/
  assets/
    css/style.css
    js/main.js
    js/lightbox.js
    images/
  config/app.php
  data/
    projects.php
    visual-works.php
    skills.php
    journey.php
  includes/
    header.php
    navbar.php
    footer.php
    project-card.php
    visual-card.php
  pages/project-detail.php
  index.php
  projects.php
  visual-works.php
```

## Cara Menjalankan di Local

1. Simpan folder project di `c:\laragon\www\RaffxyNest`.
2. Jalankan Laragon atau XAMPP.
3. Buka `http://localhost/RaffxyNest/index.php`.

## Base URL

Atur base URL di `config/app.php`.

```php
$baseUrl = '/RaffxyNest'; // local Laragon
```

Untuk hosting domain utama, ganti menjadi:

```php
$baseUrl = '';
```

Untuk hosting subfolder, ganti menjadi:

```php
$baseUrl = '/nama-folder';
```

Semua link halaman, CSS, JavaScript, dan gambar memakai helper `url_path()` atau `asset_path()`.

## Mengganti Konten Project

Edit `data/projects.php`. Semua project utama dan Project Lab ada di file ini. Untuk menambah project baru, tambahkan item array baru dengan `slug`, `name`, `category`, `group`, `status`, `year`, `tech_stack`, `short_description`, `overview`, `features`, `note`, `roadmap`, `thumbnail`, dan `screenshots`.

Detail project otomatis bisa dibuka lewat:

```text
projects.php?slug=slug-project
```

## Mengganti Foto Visual Works

Edit `data/visual-works.php`, lalu simpan gambar asli di `assets/images/visual-works/`. Jika file gambar belum ada, website otomatis menampilkan placeholder branded.

## Catatan V1

V1 hanya public website. Admin panel, database, login, CMS, dan pengelolaan konten dinamis akan dibuat di V2.
