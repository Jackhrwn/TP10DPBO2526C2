<?php
// Model Kategori: mengelola query tabel kategori (CRUD)
class KategoriModel
{
    // Menyimpan koneksi PDO
    private $db;

    // Constructor menerima koneksi PDO dari index.php
    public function __construct($db)
    {
        // Simpan koneksi ke properti
        $this->db = $db;
    }

    // READ: ambil semua kategori
    public function getAll()
    {
        // Jalankan query dan kembalikan semua baris
        return $this->db->query('SELECT * FROM kategori ORDER BY id ASC')->fetchAll();
    }

    // READ: ambil satu kategori berdasarkan id
    public function getById($id)
    {
        // Siapkan query dengan parameter agar aman dari SQL injection
        $stmt = $this->db->prepare('SELECT * FROM kategori WHERE id = :id');
        // Eksekusi query dengan nilai id
        $stmt->execute([':id' => $id]);
        // Kembalikan satu baris (atau false jika tidak ada)
        return $stmt->fetch();
    }

    // CREATE: tambah kategori baru
    public function create($nama, $deskripsi)
    {
        // Siapkan query insert
        $stmt = $this->db->prepare('INSERT INTO kategori (nama_kategori, deskripsi) VALUES (:nama, :deskripsi)');
        // Eksekusi dengan data dari form
        return $stmt->execute([':nama' => $nama, ':deskripsi' => $deskripsi]);
    }

    // UPDATE: ubah data kategori
    public function update($id, $nama, $deskripsi)
    {
        // Siapkan query update
        $stmt = $this->db->prepare('UPDATE kategori SET nama_kategori = :nama, deskripsi = :deskripsi WHERE id = :id');
        // Eksekusi dengan data baru
        return $stmt->execute([':nama' => $nama, ':deskripsi' => $deskripsi, ':id' => $id]);
    }

    // DELETE: hapus kategori
    public function delete($id)
    {
        // Siapkan query delete
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = :id');
        // Eksekusi dengan id yang dipilih
        return $stmt->execute([':id' => $id]);
    }

    // Hitung jumlah kategori (untuk dashboard)
    public function countAll()
    {
        // Ambil nilai COUNT dari query
        return (int) $this->db->query('SELECT COUNT(*) FROM kategori')->fetchColumn();
    }
}
