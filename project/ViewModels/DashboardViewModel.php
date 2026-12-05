<?php
// ViewModel Dashboard: menyiapkan data ringkasan untuk halaman beranda (home.html)
class DashboardViewModel extends BaseViewModel
{
    // Model-model yang dihitung jumlah datanya
    private $kategoriModel;
    private $menuModel;
    private $pelangganModel;
    private $pesananModel;

    // Constructor menerima keempat Model
    public function __construct($kategoriModel, $menuModel, $pelangganModel, $pesananModel)
    {
        // Panggil constructor parent
        parent::__construct();
        // Simpan model kategori
        $this->kategoriModel = $kategoriModel;
        // Simpan model menu
        $this->menuModel = $menuModel;
        // Simpan model pelanggan
        $this->pelangganModel = $pelangganModel;
        // Simpan model pesanan
        $this->pesananModel = $pesananModel;
    }

    // Menampilkan halaman beranda
    public function index()
    {
        // Baca template beranda
        $tpl = $this->loadView('home');
        // Bind jumlah data tiap tabel
        $tpl = $this->bind($tpl, [
            'jml_kategori' => $this->kategoriModel->countAll(),
            'jml_menu' => $this->menuModel->countAll(),
            'jml_pelanggan' => $this->pelangganModel->countAll(),
            'jml_pesanan' => $this->pesananModel->countAll(),
        ]);
        // Kembalikan halaman lengkap
        return $this->renderPage('Beranda', $tpl, 'home');
    }
}
