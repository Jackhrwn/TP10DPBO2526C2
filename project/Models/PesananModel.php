<?php
// Model Pesanan: mengelola query tabel pesanan (CRUD), berelasi ke pelanggan dan menu
class PesananModel
{
    // Menyimpan koneksi PDO
    private $db;

    // Constructor menerima koneksi PDO
    public function __construct($db)
    {
        // Simpan koneksi ke properti
        $this->db = $db;
    }

    // READ: ambil semua pesanan beserta nama pelanggan, nama menu, dan total harga
    public function getAll()
    {
        // Query JOIN pesanan dengan pelanggan dan menu; total = harga x jumlah
        $sql = 'SELECT p.id, p.jumlah, p.status, pl.nama_pelanggan, m.nama_menu,
                       (m.harga * p.jumlah) AS total
                FROM pesanan p
                JOIN pelanggan pl ON p.id_pelanggan = pl.id
                JOIN menu m ON p.id_menu = m.id
                ORDER BY p.id ASC';
        // Jalankan query dan kembalikan hasilnya
        return $this->db->query($sql)->fetchAll();
    }

    // READ: ambil satu pesanan berdasarkan id
    public function getById($id)
    {
        // Siapkan query dengan parameter
        $stmt = $this->db->prepare('SELECT * FROM pesanan WHERE id = :id');
        // Eksekusi query
        $stmt->execute([':id' => $id]);
        // Kembalikan satu baris
        return $stmt->fetch();
    }

    // CREATE: tambah pesanan baru
    public function create($idPelanggan, $idMenu, $jumlah, $status)
    {
        // Siapkan query insert
        $stmt = $this->db->prepare('INSERT INTO pesanan (id_pelanggan, id_menu, jumlah, status) VALUES (:pel, :menu, :jml, :status)');
        // Eksekusi dengan data dari form
        return $stmt->execute([':pel' => $idPelanggan, ':menu' => $idMenu, ':jml' => $jumlah, ':status' => $status]);
    }

    // UPDATE: ubah data pesanan
    public function update($id, $idPelanggan, $idMenu, $jumlah, $status)
    {
        // Siapkan query update
        $stmt = $this->db->prepare('UPDATE pesanan SET id_pelanggan = :pel, id_menu = :menu, jumlah = :jml, status = :status WHERE id = :id');
        // Eksekusi dengan data baru
        return $stmt->execute([':pel' => $idPelanggan, ':menu' => $idMenu, ':jml' => $jumlah, ':status' => $status, ':id' => $id]);
    }

    // DELETE: hapus pesanan
    public function delete($id)
    {
        // Siapkan query delete
        $stmt = $this->db->prepare('DELETE FROM pesanan WHERE id = :id');
        // Eksekusi dengan id yang dipilih
        return $stmt->execute([':id' => $id]);
    }

    // Hitung jumlah pesanan (untuk dashboard)
    public function countAll()
    {
        // Ambil nilai COUNT dari query
        return (int) $this->db->query('SELECT COUNT(*) FROM pesanan')->fetchColumn();
    }
}
