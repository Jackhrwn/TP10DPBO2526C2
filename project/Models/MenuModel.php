<?php
// Model Menu: mengelola query tabel menu (CRUD), berelasi ke kategori
class MenuModel
{
    // Menyimpan koneksi PDO
    private $db;

    // Constructor menerima koneksi PDO
    public function __construct($db)
    {
        // Simpan koneksi ke properti
        $this->db = $db;
    }

    // READ: ambil semua menu beserta nama kategorinya (JOIN)
    public function getAll()
    {
        // Query JOIN menu dengan kategori lewat foreign key id_kategori
        $sql = 'SELECT m.*, k.nama_kategori
                FROM menu m
                JOIN kategori k ON m.id_kategori = k.id
                ORDER BY m.id ASC';
        // Jalankan query dan kembalikan hasilnya
        return $this->db->query($sql)->fetchAll();
    }

    // READ: ambil satu menu berdasarkan id
    public function getById($id)
    {
        // Siapkan query dengan parameter
        $stmt = $this->db->prepare('SELECT * FROM menu WHERE id = :id');
        // Eksekusi query
        $stmt->execute([':id' => $id]);
        // Kembalikan satu baris
        return $stmt->fetch();
    }

    // CREATE: tambah menu baru
    public function create($idKategori, $nama, $harga)
    {
        // Siapkan query insert
        $stmt = $this->db->prepare('INSERT INTO menu (id_kategori, nama_menu, harga) VALUES (:kat, :nama, :harga)');
        // Eksekusi dengan data dari form
        return $stmt->execute([':kat' => $idKategori, ':nama' => $nama, ':harga' => $harga]);
    }

    // UPDATE: ubah data menu
    public function update($id, $idKategori, $nama, $harga)
    {
        // Siapkan query update
        $stmt = $this->db->prepare('UPDATE menu SET id_kategori = :kat, nama_menu = :nama, harga = :harga WHERE id = :id');
        // Eksekusi dengan data baru
        return $stmt->execute([':kat' => $idKategori, ':nama' => $nama, ':harga' => $harga, ':id' => $id]);
    }

    // DELETE: hapus menu
    public function delete($id)
    {
        // Siapkan query delete
        $stmt = $this->db->prepare('DELETE FROM menu WHERE id = :id');
        // Eksekusi dengan id yang dipilih
        return $stmt->execute([':id' => $id]);
    }

    // Hitung jumlah menu (untuk dashboard)
    public function countAll()
    {
        // Ambil nilai COUNT dari query
        return (int) $this->db->query('SELECT COUNT(*) FROM menu')->fetchColumn();
    }
}
