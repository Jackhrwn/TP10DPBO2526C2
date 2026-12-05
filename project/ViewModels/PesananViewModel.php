<?php
// ViewModel Pesanan: jembatan antara PesananModel (+ PelangganModel & MenuModel untuk dropdown) dan template pesanan_*.html
class PesananViewModel extends BaseViewModel
{
    // Model pesanan
    private $model;
    // Model pelanggan (untuk dropdown)
    private $pelangganModel;
    // Model menu (untuk dropdown)
    private $menuModel;
    // Daftar status yang tersedia
    private $statusList = [['status' => 'Diproses'], ['status' => 'Selesai']];

    // Constructor menerima tiga Model
    public function __construct($model, $pelangganModel, $menuModel)
    {
        // Panggil constructor parent
        parent::__construct();
        // Simpan model pesanan
        $this->model = $model;
        // Simpan model pelanggan
        $this->pelangganModel = $pelangganModel;
        // Simpan model menu
        $this->menuModel = $menuModel;
    }

    // Menampilkan daftar pesanan
    public function index()
    {
        // Baca template daftar
        $tpl = $this->loadView('pesanan_list');
        // Pisahkan template satu baris dari template luar
        list($rowTpl, $tpl) = $this->splitBlock($tpl, 'rows');
        // Ambil data dari Model
        $data = $this->model->getAll();
        // Penampung semua baris HTML
        $rows = '';
        // Loop setiap pesanan
        foreach ($data as $r) {
            // Bind data ke template satu baris
            $rows .= $this->bind($rowTpl, [
                'id' => $r['id'],
                'nama_pelanggan' => $r['nama_pelanggan'],
                'nama_menu' => $r['nama_menu'],
                'jumlah' => $r['jumlah'],
                'total' => 'Rp ' . number_format($r['total'], 0, ',', '.'),
                'status' => $r['status'],
                // Class warna badge: hijau jika selesai, oranye jika diproses
                'status_class' => ($r['status'] === 'Selesai') ? 'badge-done' : 'badge-wait',
            ]);
        }
        // Bind pesan kosong jika tidak ada data
        $tpl = $this->bind($tpl, ['empty_msg' => count($data) ? '' : 'Belum ada pesanan. Catat pesanan pertama.']);
        // Bind baris-baris tabel
        $tpl = $this->bindRaw($tpl, ['rows' => $rows]);
        // Kembalikan halaman lengkap
        return $this->renderPage('Pesanan', $tpl, 'pesanan');
    }

    // Menampilkan form tambah
    public function create()
    {
        // Form kosong untuk data baru (status awal Diproses)
        return $this->showForm(['id' => '', 'id_pelanggan' => '', 'id_menu' => '', 'jumlah' => '1', 'status' => 'Diproses'], 'store', 'Tambah Pesanan', '');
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
            return $this->showForm($data, 'store', 'Tambah Pesanan', $error);
        }
        // Simpan lewat Model
        $this->model->create($data['id_pelanggan'], $data['id_menu'], $data['jumlah'], $data['status']);
        // Kembali ke daftar
        $this->redirect('pesanan');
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
            $this->redirect('pesanan');
        }
        // Tampilkan form berisi data lama
        return $this->showForm($row, 'update', 'Edit Pesanan', '');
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
            return $this->showForm($data, 'update', 'Edit Pesanan', $error);
        }
        // Perbarui lewat Model
        $this->model->update($data['id'], $data['id_pelanggan'], $data['id_menu'], $data['jumlah'], $data['status']);
        // Kembali ke daftar
        $this->redirect('pesanan');
    }

    // Menghapus data
    public function delete()
    {
        // Hapus berdasarkan id dari POST
        $this->model->delete((int) $this->post('id'));
        // Kembali ke daftar
        $this->redirect('pesanan');
    }

    // Membaca input form menjadi array
    private function readInput()
    {
        // Kumpulkan semua field form
        return [
            'id' => (int) $this->post('id'),
            'id_pelanggan' => $this->post('id_pelanggan'),
            'id_menu' => $this->post('id_menu'),
            'jumlah' => $this->post('jumlah'),
            'status' => $this->post('status'),
        ];
    }

    // Validasi sederhana, mengembalikan pesan error (kosong jika valid)
    private function validate($data)
    {
        // Pelanggan dan menu wajib dipilih
        if ($data['id_pelanggan'] === '' || $data['id_menu'] === '') {
            return 'Pelanggan dan menu wajib dipilih.';
        }
        // Jumlah harus angka minimal 1
        if (!ctype_digit($data['jumlah']) || (int) $data['jumlah'] < 1) {
            return 'Jumlah harus berupa angka minimal 1.';
        }
        // Status hanya boleh Diproses atau Selesai
        if (!in_array($data['status'], ['Diproses', 'Selesai'], true)) {
            return 'Status tidak valid.';
        }
        // Lolos validasi
        return '';
    }

    // Merender template form (dipakai untuk tambah dan edit)
    private function showForm($data, $action, $judul, $error)
    {
        // Baca template form
        $tpl = $this->loadView('pesanan_form');
        // Bind placeholder teks (disanitasi)
        $tpl = $this->bind($tpl, [
            'mode' => ($action === 'store') ? 'Tambah data' : 'Ubah data',
            'judul_form' => $judul,
            'action_url' => 'index.php?entity=pesanan&action=' . $action,
            'pesan_error' => $error,
            'id' => $data['id'],
            'jumlah' => $data['jumlah'],
        ]);
        // Bind dropdown pelanggan, menu, dan status (HTML hasil buildOptions)
        $tpl = $this->bindRaw($tpl, [
            'opsi_pelanggan' => $this->buildOptions($this->pelangganModel->getAll(), 'id', 'nama_pelanggan', $data['id_pelanggan']),
            'opsi_menu' => $this->buildOptions($this->menuModel->getAll(), 'id', 'nama_menu', $data['id_menu']),
            'opsi_status' => $this->buildOptions($this->statusList, 'status', 'status', $data['status']),
        ]);
        // Kembalikan halaman lengkap
        return $this->renderPage($judul, $tpl, 'pesanan');
    }
}
