<?php
// ViewModel Menu: jembatan antara MenuModel (+ KategoriModel untuk dropdown) dan template menu_*.html
class MenuViewModel extends BaseViewModel
{
    // Model menu
    private $model;
    // Model kategori (untuk pilihan dropdown)
    private $kategoriModel;

    // Constructor menerima dua Model
    public function __construct($model, $kategoriModel)
    {
        // Panggil constructor parent
        parent::__construct();
        // Simpan model menu
        $this->model = $model;
        // Simpan model kategori
        $this->kategoriModel = $kategoriModel;
    }

    // Menampilkan daftar menu
    public function index()
    {
        // Baca template daftar
        $tpl = $this->loadView('menu_list');
        // Pisahkan template satu baris dari template luar
        list($rowTpl, $tpl) = $this->splitBlock($tpl, 'rows');
        // Ambil data dari Model
        $data = $this->model->getAll();
        // Penampung semua baris HTML
        $rows = '';
        // Loop setiap menu
        foreach ($data as $r) {
            // Bind data ke template satu baris
            $rows .= $this->bind($rowTpl, [
                'id' => $r['id'],
                'nama_menu' => $r['nama_menu'],
                'nama_kategori' => $r['nama_kategori'],
                'harga' => 'Rp ' . number_format($r['harga'], 0, ',', '.'),
            ]);
        }
        // Bind pesan kosong jika tidak ada data
        $tpl = $this->bind($tpl, ['empty_msg' => count($data) ? '' : 'Belum ada menu. Tambahkan menu pertama.']);
        // Bind baris-baris tabel
        $tpl = $this->bindRaw($tpl, ['rows' => $rows]);
        // Kembalikan halaman lengkap
        return $this->renderPage('Menu', $tpl, 'menu');
    }

    // Menampilkan form tambah
    public function create()
    {
        // Form kosong untuk data baru
        return $this->showForm(['id' => '', 'id_kategori' => '', 'nama_menu' => '', 'harga' => ''], 'store', 'Tambah Menu', '');
    }

    // Menyimpan data baru dari form
    public function store()
    {
        // Ambil input form
        $data = $this->readInput();
        // Cek validasi
        $error = $this->validate($data);
        // Jika ada error tampilkan form lagi
        if ($error !== '') {
            return $this->showForm($data, 'store', 'Tambah Menu', $error);
        }
        // Simpan lewat Model
        $this->model->create($data['id_kategori'], $data['nama_menu'], $data['harga']);
        // Kembali ke daftar
        $this->redirect('menu');
    }

    // Menampilkan form edit
    public function edit()
    {
        // Ambil id dari URL
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        // Ambil data lama dari Model
        $row = $this->model->getById($id);
        // Jika data tidak ditemukan kembali ke daftar
        if (!$row) {
            $this->redirect('menu');
        }
        // Tampilkan form berisi data lama
        return $this->showForm($row, 'update', 'Edit Menu', '');
    }

    // Menyimpan perubahan dari form edit
    public function update()
    {
        // Ambil input form
        $data = $this->readInput();
        // Cek validasi
        $error = $this->validate($data);
        // Jika ada error tampilkan form lagi
        if ($error !== '') {
            return $this->showForm($data, 'update', 'Edit Menu', $error);
        }
        // Perbarui lewat Model
        $this->model->update($data['id'], $data['id_kategori'], $data['nama_menu'], $data['harga']);
        // Kembali ke daftar
        $this->redirect('menu');
    }

    // Menghapus data
    public function delete()
    {
        // Hapus berdasarkan id dari POST
        $this->model->delete((int) $this->post('id'));
        // Kembali ke daftar
        $this->redirect('menu');
    }

    // Membaca input form menjadi array
    private function readInput()
    {
        // Kumpulkan semua field form
        return [
            'id' => (int) $this->post('id'),
            'id_kategori' => $this->post('id_kategori'),
            'nama_menu' => $this->post('nama_menu'),
            'harga' => $this->post('harga'),
        ];
    }

    // Validasi sederhana, mengembalikan pesan error (kosong jika valid)
    private function validate($data)
    {
        // Semua kolom wajib diisi
        if ($data['id_kategori'] === '' || $data['nama_menu'] === '' || $data['harga'] === '') {
            return 'Semua kolom wajib diisi.';
        }
        // Harga harus angka lebih dari 0
        if (!ctype_digit($data['harga']) || (int) $data['harga'] <= 0) {
            return 'Harga harus berupa angka lebih dari 0.';
        }
        // Lolos validasi
        return '';
    }

    // Merender template form (dipakai untuk tambah dan edit)
    private function showForm($data, $action, $judul, $error)
    {
        // Baca template form
        $tpl = $this->loadView('menu_form');
        // Bind placeholder teks (disanitasi)
        $tpl = $this->bind($tpl, [
            'mode' => ($action === 'store') ? 'Tambah data' : 'Ubah data',
            'judul_form' => $judul,
            'action_url' => 'index.php?entity=menu&action=' . $action,
            'pesan_error' => $error,
            'id' => $data['id'],
            'nama_menu' => $data['nama_menu'],
            'harga' => $data['harga'],
        ]);
        // Bind dropdown kategori (HTML hasil buildOptions)
        $tpl = $this->bindRaw($tpl, [
            'opsi_kategori' => $this->buildOptions($this->kategoriModel->getAll(), 'id', 'nama_kategori', $data['id_kategori']),
        ]);
        // Kembalikan halaman lengkap
        return $this->renderPage($judul, $tpl, 'menu');
    }
}
