<?php
// BaseViewModel: berisi fungsi bantu data binding yang dipakai semua ViewModel
abstract class BaseViewModel
{
    // Lokasi folder template HTML
    protected $viewPath;

    // Constructor: menentukan folder Views
    public function __construct()
    {
        // Folder Views berada satu level di atas folder ViewModels
        $this->viewPath = __DIR__ . '/../Views/';
    }

    // Sanitasi teks agar aman dari XSS
    protected function e($value)
    {
        // Ubah karakter khusus HTML menjadi entity
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    // Membaca file template .html dari folder Views
    protected function loadView($name)
    {
        // file_get_contents membaca isi template sebagai string
        return file_get_contents($this->viewPath . $name . '.html');
    }

    // Data binding: ganti {{key}} dengan nilai yang SUDAH disanitasi
    protected function bind($template, array $data)
    {
        // Daftar placeholder yang dicari
        $keys = [];
        // Daftar nilai pengganti
        $values = [];
        // Loop setiap pasangan key => value
        foreach ($data as $key => $value) {
            // Bentuk placeholder {{key}}
            $keys[] = '{{' . $key . '}}';
            // Sanitasi nilai dengan htmlspecialchars
            $values[] = $this->e($value);
        }
        // Ganti semua placeholder sekaligus dengan str_replace
        return str_replace($keys, $values, $template);
    }

    // Data binding untuk potongan HTML yang dibuat ViewModel sendiri (tanpa sanitasi ulang)
    protected function bindRaw($template, array $data)
    {
        // Daftar placeholder yang dicari
        $keys = [];
        // Daftar nilai pengganti
        $values = [];
        // Loop setiap pasangan key => value
        foreach ($data as $key => $value) {
            // Bentuk placeholder {{key}}
            $keys[] = '{{' . $key . '}}';
            // Nilai dipakai apa adanya (isinya sudah disanitasi saat dibuat)
            $values[] = $value;
        }
        // Ganti semua placeholder sekaligus dengan str_replace
        return str_replace($keys, $values, $template);
    }

    // Memisahkan blok baris berulang di antara <!-- BEGIN:nama --> dan <!-- END:nama -->
    protected function splitBlock($template, $name)
    {
        // Penanda awal blok
        $begin = '<!-- BEGIN:' . $name . ' -->';
        // Penanda akhir blok
        $end = '<!-- END:' . $name . ' -->';
        // Posisi awal blok
        $start = strpos($template, $begin);
        // Posisi akhir blok
        $stop = strpos($template, $end);
        // Isi blok = template untuk satu baris
        $inner = substr($template, $start + strlen($begin), $stop - $start - strlen($begin));
        // Template luar: blok diganti placeholder {{nama}}
        $outer = substr($template, 0, $start) . '{{' . $name . '}}' . substr($template, $stop + strlen($end));
        // Kembalikan [template baris, template luar]
        return [$inner, $outer];
    }

    // Membuat tag <option> untuk elemen <select>
    protected function buildOptions(array $rows, $valueKey, $labelKey, $selected)
    {
        // Penampung hasil HTML
        $html = '';
        // Loop setiap baris data
        foreach ($rows as $row) {
            // Tandai option yang sedang terpilih
            $isSelected = ((string) $row[$valueKey] === (string) $selected) ? ' selected' : '';
            // Susun tag option dengan nilai yang sudah disanitasi
            $html .= '<option value="' . $this->e($row[$valueKey]) . '"' . $isSelected . '>'
                . $this->e($row[$labelKey]) . '</option>';
        }
        // Kembalikan semua option
        return $html;
    }

    // Membungkus konten halaman ke dalam layout.html
    protected function renderPage($judul, $content, $active)
    {
        // Baca template layout utama
        $layout = $this->loadView('layout');
        // Penampung class "active" untuk menu navigasi
        $nav = [];
        // Loop semua menu navigasi
        foreach (['home', 'kategori', 'menu', 'pelanggan', 'pesanan'] as $item) {
            // Menu aktif diberi class "active", lainnya kosong
            $nav['nav_' . $item] = ($item === $active) ? 'active' : '';
        }
        // Bind judul dan class navigasi (disanitasi)
        $layout = $this->bind($layout, array_merge(['judul' => $judul], $nav));
        // Bind konten halaman (HTML yang sudah jadi)
        return $this->bindRaw($layout, ['content' => $content]);
    }

    // Mengambil input POST yang sudah di-trim
    protected function post($key)
    {
        // Jika key ada ambil nilainya, jika tidak kosong
        return isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }

    // Pindah ke halaman daftar sebuah entity lalu hentikan script
    protected function redirect($entity)
    {
        // Kirim header redirect
        header('Location: index.php?entity=' . $entity);
        // Hentikan eksekusi agar tidak ada output lain
        exit;
    }
}
