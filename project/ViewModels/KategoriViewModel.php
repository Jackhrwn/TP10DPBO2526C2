<?php
// ViewModel Kategori: jembatan antara KategoriModel dan template kategori_*.html
class KategoriViewModel extends BaseViewModel
{
    // Menyimpan objek Model
    private $model;

    // Constructor menerima KategoriModel
    public function __construct($model)
    {
        // Panggil constructor parent
        parent::__construct();
        // Simpan model
        $this->model = $model;
    }

    // Menampilkan daftar kategori
    public function index()
    {
        // Baca template daftar
        $tpl = $this->loadView('kategori_list');
        // Pisahkan template satu baris dari template luar
        list($rowTpl, $tpl) = $this->splitBlock($tpl, 'rows');
        // Ambil data dari Model
        $data = $this->model->getAll();
        // Penampung semua baris HTML
        $rows = '';
        // Loop setiap kategori
        foreach ($data as $r) {
            // Bind data ke template satu baris
            $rows .= $this->bind($rowTpl, [
                'id' => $r['id'],
                'nama_kategori' => $r['nama_kategori'],
                'deskripsi' => $r['deskripsi'],
            ]);
        }
        // Bind pesan kosong jika tidak ada data
        $tpl = $this->bind($tpl, ['empty_msg' => count($data) ? '' : 'Belum ada kategori. Tambahkan kategori pertama.']);
        // Bind baris-baris tabel
        $tpl = $this->bindRaw($tpl, ['rows' => $rows]);
        // Kembalikan halaman lengkap
        return $this->renderPage('Kategori', $tpl, 'kategori');
    }

    // Menampilkan form tambah
    public function create()
    {
        // Form kosong untuk data baru
        return $this->showForm(['id' => '', 'nama_kategori' => '', 'deskripsi' => ''], 'store', 'Tambah Kategori', '');
    }

    // Menyimpan data baru dari form
    public function store()
    {
        // Ambil input form
        $data = $this->readInput();
        // Validasi: semua kolom wajib diisi
        if ($data['nama_kategori'] === '' || $data['deskripsi'] === '') {
            // Tampilkan form lagi beserta pesan error
            return $this->showForm($data, 'store', 'Tambah Kategori', 'Semua kolom wajib diisi.');
        }
        // Simpan lewat Model
        $this->model->create($data['nama_kategori'], $data['deskripsi']);
        // Kembali ke daftar
        $this->redirect('kategori');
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
            $this->redirect('kategori');
        }
        // Tampilkan form berisi data lama
        return $this->showForm($row, 'update', 'Edit Kategori', '');
    }

    // Menyimpan perubahan dari form edit
    public function update()
    {
        // Ambil input form
        $data = $this->readInput();
        // Validasi: semua kolom wajib diisi
        if ($data['nama_kategori'] === '' || $data['deskripsi'] === '') {
            // Tampilkan form lagi beserta pesan error
            return $this->showForm($data, 'update', 'Edit Kategori', 'Semua kolom wajib diisi.');
        }
        // Perbarui lewat Model
        $this->model->update($data['id'], $data['nama_kategori'], $data['deskripsi']);
        // Kembali ke daftar
        $this->redirect('kategori');
    }

    // Menghapus data
    public function delete()
    {
        // Hapus berdasarkan id dari POST
        $this->model->delete((int) $this->post('id'));
        // Kembali ke daftar
        $this->redirect('kategori');
    }

    // Membaca input form menjadi array
    private function readInput()
    {
        // Kumpulkan semua field form
        return [
            'id' => (int) $this->post('id'),
            'nama_kategori' => $this->post('nama_kategori'),
            'deskripsi' => $this->post('deskripsi'),
        ];
    }

    // Merender template form (dipakai untuk tambah dan edit)
    private function showForm($data, $action, $judul, $error)
    {
        // Baca template form
        $tpl = $this->loadView('kategori_form');
        // Bind semua placeholder form
        $tpl = $this->bind($tpl, [
            'mode' => ($action === 'store') ? 'Tambah data' : 'Ubah data',
            'judul_form' => $judul,
            'action_url' => 'index.php?entity=kategori&action=' . $action,
            'pesan_error' => $error,
            'id' => $data['id'],
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi' => $data['deskripsi'],
        ]);
        // Kembalikan halaman lengkap
        return $this->renderPage($judul, $tpl, 'kategori');
    }
}
