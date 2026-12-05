<?php
// index.php: entry point + router. Membaca parameter entity & action lalu memanggil ViewModel.

// Muat konfigurasi koneksi database
require_once __DIR__ . '/config/database.php';
// Muat semua Model
require_once __DIR__ . '/Models/KategoriModel.php';
require_once __DIR__ . '/Models/MenuModel.php';
require_once __DIR__ . '/Models/PelangganModel.php';
require_once __DIR__ . '/Models/PesananModel.php';
// Muat ViewModel dasar lalu semua ViewModel turunannya
require_once __DIR__ . '/ViewModels/BaseViewModel.php';
require_once __DIR__ . '/ViewModels/DashboardViewModel.php';
require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/MenuViewModel.php';
require_once __DIR__ . '/ViewModels/PelangganViewModel.php';
require_once __DIR__ . '/ViewModels/PesananViewModel.php';

// Buat koneksi database
$db = (new Database())->getConnection();

// Inisialisasi semua Model dengan koneksi yang sama
$kategoriModel = new KategoriModel($db);
$menuModel = new MenuModel($db);
$pelangganModel = new PelangganModel($db);
$pesananModel = new PesananModel($db);

// Ambil entity dan action dari URL (default: home dan index)
$entity = isset($_GET['entity']) ? $_GET['entity'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Pilih ViewModel sesuai entity
switch ($entity) {
    case 'kategori':
        // ViewModel untuk tabel kategori
        $vm = new KategoriViewModel($kategoriModel);
        break;
    case 'menu':
        // ViewModel untuk tabel menu (butuh model kategori untuk dropdown)
        $vm = new MenuViewModel($menuModel, $kategoriModel);
        break;
    case 'pelanggan':
        // ViewModel untuk tabel pelanggan
        $vm = new PelangganViewModel($pelangganModel);
        break;
    case 'pesanan':
        // ViewModel untuk tabel pesanan (butuh model pelanggan & menu untuk dropdown)
        $vm = new PesananViewModel($pesananModel, $pelangganModel, $menuModel);
        break;
    default:
        // Selain itu tampilkan beranda
        $vm = new DashboardViewModel($kategoriModel, $menuModel, $pelangganModel, $pesananModel);
        // Beranda hanya punya action index
        $action = 'index';
}

// Daftar action yang diizinkan
$allowed = ['index', 'create', 'store', 'edit', 'update', 'delete'];
// Jika action tidak dikenal atau tidak ada di ViewModel, kembali ke index
if (!in_array($action, $allowed, true) || !method_exists($vm, $action)) {
    $action = 'index';
}
// Action yang mengubah data hanya boleh lewat method POST
if (in_array($action, ['store', 'update', 'delete'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $action = 'index';
}

// Jalankan action dan tampilkan hasil render ke browser
try {
    // Panggil method ViewModel sesuai action
    $output = $vm->$action();
    // Jika method mengembalikan HTML, tampilkan
    if (is_string($output)) {
        echo $output;
    }
} catch (PDOException $e) {
    // Jika query gagal, tampilkan pesan error yang aman
    echo 'Terjadi kesalahan database: ' . htmlspecialchars($e->getMessage());
}
