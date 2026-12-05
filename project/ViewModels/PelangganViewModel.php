<?php
// ViewModel Pelanggan: jembatan antara PelangganModel dan template pelanggan_*.html
class PelangganViewModel extends BaseViewModel
{
    // Menyimpan objek Model
    private $model;

    // Constructor menerima PelangganModel
    public function __construct($model)
    {
        // Panggil constructor parent
        parent::__construct();
        // Simpan model
        $this->model = $model;
    }

    // Menampilkan daftar pelanggan
    public function index()
    {
        // Baca template daftar
        $tpl = $this->loadView('pelanggan_list');
        // Pisahkan template satu baris dari template luar
        list($rowTpl, $tpl) = $this->splitBlock($tpl, 'rows');
        // Ambil data dari Model
        $data = $this->model->getAll();
        // Penampung semua baris HTML
        $rows = '';
        // Loop setiap pelanggan
        foreach ($data as $r) {
            // Bind data ke template satu baris
            $rows .= $this->bind($rowTpl, [
                'id' => $r['id'],
                'nama_pelanggan' => $r['nama_pelanggan'],
                'kontak' => $r['kontak'],
            ]);
        }
        // Bind pesan kosong jika tidak ada data
        $tpl = $this->bind($tpl, ['empty_msg' => count($data) ? '' : 'Belum ada pelanggan. Tambahkan pelanggan pertama.']);
        // Bind baris-baris tabel
        $tpl = $this->bindRaw($tpl, ['rows' => $rows]);
        // Kembalikan halaman lengkap
        return $this->renderPage('Pelanggan', $tpl, 'pelanggan');
    }

    // Menampilkan form tambah
    public function create()
    {
        // Form kosong untuk data baru
        return $this->showForm(['id' => '', 'nama_pelanggan' => '', 'kontak' => ''], 'store', 'Tambah Pelanggan', '');
    }

    // Menyimpan data baru dari form
    public function store()
    {
        // Ambil input form
        $data = $this->readInput();
        // Validasi: semua kolom wajib diisi
        if ($data['nama_pelanggan'] === '' || $data['kontak'] === '') {
            // Tampilkan form lagi beserta pesan error
            return $this->showForm($data, 'store', 'Tambah Pelanggan', 'Semua kolom wajib diisi.');
        }
        // Simpan lewat Model
        $this->model->create($data['nama_pelanggan'], $data['kontak']);
        // Kembali ke daftar
        $this->redirect('pelanggan');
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
            $this->redirect('pelanggan');
        }
        // Tampilkan form berisi data lama
        return $this->showForm($row, 'update', 'Edit Pelanggan', '');
    }

    // Menyimpan perubahan dari form edit
    public function update()
    {
        // Ambil input form
        $data = $this->readInput();
        // Validasi: semua kolom wajib diisi
        if ($data['nama_pelanggan'] === '' || $data['kontak'] === '') {
            // Tampilkan form lagi beserta pesan error
            return $this->showForm($data, 'update', 'Edit Pelanggan', 'Semua kolom wajib diisi.');
        }
        // Perbarui lewat Model
        $this->model->update($data['id'], $data['nama_pelanggan'], $data['kontak']);
        // Kembali ke daftar
        $this->redirect('pelanggan');
    }

    // Menghapus data
    public function delete()
    {
        // Hapus berdasarkan id dari POST
        $this->model->delete((int) $this->post('id'));
        // Kembali ke daftar
        $this->redirect('pelanggan');
    }

    // Membaca input form menjadi array
    private function readInput()
    {
        // Kumpulkan semua field form
        return [
            'id' => (int) $this->post('id'),
            'nama_pelanggan' => $this->post('nama_pelanggan'),
            'kontak' => $this->post('kontak'),
        ];
    }

    // Merender template form (dipakai untuk tambah dan edit)
    private function showForm($data, $action, $judul, $error)
    {
        // Baca template form
        $tpl = $this->loadView('pelanggan_form');
        // Bind semua placeholder form
        $tpl = $this->bind($tpl, [
            'mode' => ($action === 'store') ? 'Tambah data' : 'Ubah data',
            'judul_form' => $judul,
            'action_url' => 'index.php?entity=pelanggan&action=' . $action,
            'pesan_error' => $error,
            'id' => $data['id'],
            'nama_pelanggan' => $data['nama_pelanggan'],
            'kontak' => $data['kontak'],
        ]);
        // Kembalikan halaman lengkap
        return $this->renderPage($judul, $tpl, 'pelanggan');
    }
}
