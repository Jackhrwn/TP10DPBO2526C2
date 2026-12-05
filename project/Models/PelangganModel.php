<?php
// Model Pelanggan: mengelola query tabel pelanggan (CRUD)
class PelangganModel
{
    // Menyimpan koneksi PDO
    private $db;

    // Constructor menerima koneksi PDO
    public function __construct($db)
    {
        // Simpan koneksi ke properti
        $this->db = $db;
    }

    // READ: ambil semua pelanggan
    public function getAll()
    {
        // Jalankan query dan kembalikan semua baris
        return $this->db->query('SELECT * FROM pelanggan ORDER BY id ASC')->fetchAll();
    }

    // READ: ambil satu pelanggan berdasarkan id
    public function getById($id)
    {
        // Siapkan query dengan parameter
        $stmt = $this->db->prepare('SELECT * FROM pelanggan WHERE id = :id');
        // Eksekusi query
        $stmt->execute([':id' => $id]);
        // Kembalikan satu baris
        return $stmt->fetch();
    }

    // CREATE: tambah pelanggan baru
    public function create($nama, $kontak)
    {
        // Siapkan query insert
        $stmt = $this->db->prepare('INSERT INTO pelanggan (nama_pelanggan, kontak) VALUES (:nama, :kontak)');
        // Eksekusi dengan data dari form
        return $stmt->execute([':nama' => $nama, ':kontak' => $kontak]);
    }

    // UPDATE: ubah data pelanggan
    public function update($id, $nama, $kontak)
    {
        // Siapkan query update
        $stmt = $this->db->prepare('UPDATE pelanggan SET nama_pelanggan = :nama, kontak = :kontak WHERE id = :id');
        // Eksekusi dengan data baru
        return $stmt->execute([':nama' => $nama, ':kontak' => $kontak, ':id' => $id]);
    }

    // DELETE: hapus pelanggan
    public function delete($id)
    {
        // Siapkan query delete
        $stmt = $this->db->prepare('DELETE FROM pelanggan WHERE id = :id');
        // Eksekusi dengan id yang dipilih
        return $stmt->execute([':id' => $id]);
    }

    // Hitung jumlah pelanggan (untuk dashboard)
    public function countAll()
    {
        // Ambil nilai COUNT dari query
        return (int) $this->db->query('SELECT COUNT(*) FROM pelanggan')->fetchColumn();
    }
}
