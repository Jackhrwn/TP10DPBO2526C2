# TP10DPBO2526C2 – Sistem Manajemen Caffe "Maja Koffie"

Web app **PHP Native** dengan arsitektur **MVVM** (Model–View–ViewModel) untuk mengelola caffe: kategori menu, menu, pelanggan, dan pesanan.

## Janji
Saya **Jaka Permana Herawan** dengan NIM **2509371** mengerjakan Tugas Praktikum 10 pada
Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka
saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Tema & Fitur
- Tema: **Sistem Manajemen Caffe** (berbeda dari contoh modul, Rental Kendaraan).
- CRUD lengkap (Create, Read, Update, Delete) untuk **semua 4 tabel**.
- Halaman Beranda berisi ringkasan jumlah data dan pintasan ke tiap menu.
- Validasi sederhana di ViewModel (kolom wajib, harga/jumlah harus angka positif).
- Responsif: HP (navigasi bawah, tabel menjadi kartu), tablet (navigasi bawah, pintasan 2 kolom), desktop (navigasi menjadi sidebar kiri).

## Struktur Database (`maja_koffie`)
| Tabel | Kolom | Keterangan |
|---|---|---|
| `kategori` | `id` (PK), `nama_kategori`, `deskripsi` | Kategori menu |
| `menu` | `id` (PK), `id_kategori` (FK), `nama_menu`, `harga` | Menu caffe |
| `pelanggan` | `id` (PK), `nama_pelanggan`, `kontak` | Data pelanggan |
| `pesanan` | `id` (PK), `id_pelanggan` (FK), `id_menu` (FK), `jumlah`, `status` | Pesanan pelanggan |

Relasi (Primary Key – Foreign Key):
1. `menu.id_kategori` → `kategori.id`
2. `pesanan.id_pelanggan` → `pelanggan.id`
3. `pesanan.id_menu` → `menu.id`

Semua foreign key memakai `ON DELETE CASCADE`: menghapus data induk ikut menghapus data anaknya (konfirmasi ditampilkan sebelum hapus).

## Struktur Repo
```
TP10DPBO2526C2.../
├── project/
│   ├── config/database.php          # koneksi PDO
│   ├── database/db_mvvm.sql         # struktur tabel + data awal
│   ├── Models/                      # query CRUD per tabel
│   │   ├── KategoriModel.php
│   │   ├── MenuModel.php
│   │   ├── PelangganModel.php
│   │   └── PesananModel.php
│   ├── ViewModels/                  # penghubung Model dan View (data binding)
│   │   ├── BaseViewModel.php        # fungsi bantu: bind, sanitasi, layout, redirect
│   │   ├── DashboardViewModel.php
│   │   ├── KategoriViewModel.php
│   │   ├── MenuViewModel.php
│   │   ├── PelangganViewModel.php
│   │   └── PesananViewModel.php
│   ├── Views/                       # template HTML murni (tanpa <?php ?>)
│   │   ├── layout.html, home.html
│   │   ├── kategori_list.html / kategori_form.html
│   │   ├── menu_list.html / menu_form.html
│   │   ├── pelanggan_list.html / pelanggan_form.html
│   │   └── pesanan_list.html / pesanan_form.html
│   ├── assets/css/style.css         # gaya tampilan
│   └── index.php                    # entry point & router
├── dokumentasi/                     # screen record
└── README.md
```

## Penerapan MVVM
- **Model** (`Models/`): hanya berisi query PDO (prepared statement) ke database. Tidak tahu apa pun tentang tampilan.
- **ViewModel** (`ViewModels/`): mengambil data dari Model, memvalidasi input, mengubah format (mis. `Rp 22.000`), lalu mengikatnya ke template.
- **View** (`Views/*.html`): HTML murni tanpa tag `<?php ... ?>`; hanya memakai placeholder `{{nama}}`.

### Data Binding
1. ViewModel membaca template dengan `file_get_contents()` (`BaseViewModel::loadView`).
2. Placeholder `{{...}}` diganti dengan `str_replace()` (`BaseViewModel::bind`), dan setiap nilai disanitasi dengan `htmlspecialchars()` terlebih dahulu.
3. Baris tabel yang berulang ditandai `<!-- BEGIN:rows -->` ... `<!-- END:rows -->` di file list. ViewModel mengambil blok itu sebagai template satu baris, mengisinya untuk setiap data, lalu memasukkannya ke `{{rows}}`.
4. Dropdown (`{{opsi_kategori}}`, `{{opsi_pelanggan}}`, `{{opsi_menu}}`, `{{opsi_status}}`) dibuat ViewModel dengan nilai yang sudah disanitasi (`bindRaw`, tanpa sanitasi ulang).
5. Hasil halaman dibungkus `layout.html` lewat `{{content}}`.

### Routing (`index.php`)
URL memakai parameter `entity` dan `action`:

| Action | Method | Fungsi |
|---|---|---|
| `index` | GET | Menampilkan daftar |
| `create` | GET | Form tambah |
| `store` | POST | Simpan data baru |
| `edit&id=..` | GET | Form edit |
| `update` | POST | Simpan perubahan |
| `delete` | POST | Hapus data |

Contoh: `index.php?entity=menu&action=create`. Entity yang tersedia: `home`, `kategori`, `menu`, `pelanggan`, `pesanan`. Action `store`, `update`, dan `delete` hanya diproses lewat POST.

## Pemenuhan Ketentuan Tugas
- [x] Minimal 4 tabel → `kategori`, `menu`, `pelanggan`, `pesanan`
- [x] Tiap tabel minimal 2 kolom
- [x] Minimal 2 relasi PK–FK → ada 3 relasi
- [x] CRUD untuk semua tabel
- [x] Struktur MVVM PHP Native: `config/`, `Models/`, `ViewModels/`, `Views/`, `index.php`
- [x] Data binding dengan template `.html` murni, `{{...}}`, `file_get_contents()`, `str_replace()`, dan `htmlspecialchars()`

## Dokumentasi

### CRUD Kategori
<img width="960" height="498" alt="CRUD Kategori" src="https://github.com/user-attachments/assets/48b265f1-b295-4dfd-b6d2-c4531ee6e0a8" />

### CRUD Menu
<img width="960" height="503" alt="CRUD Menu" src="https://github.com/user-attachments/assets/a2535feb-2427-42a7-9f13-feaafad3a39f" />

### CRUD Pelanggan
<img width="960" height="502" alt="CRUD Pelanggan" src="https://github.com/user-attachments/assets/7522253a-3e97-41bd-a068-870537f8ae24" />

### CRUD Pesanan
<img width="960" height="500" alt="CRUD Pesanan" src="https://github.com/user-attachments/assets/aac822a3-10fd-4f83-b6db-6dbdb83c9170" />
