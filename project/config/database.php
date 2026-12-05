<?php
// Kelas Database: menyimpan konfigurasi dan membuat koneksi PDO ke MySQL
class Database
{
    // Alamat server database
    private $host = 'localhost';
    // Nama database yang dipakai aplikasi
    private $dbName = 'db_mvvm';
    // Username database (default XAMPP adalah root)
    private $username = 'root';
    // Password database (default XAMPP kosong)
    private $password = '';

    // Method untuk membuat dan mengembalikan objek koneksi PDO
    public function getConnection()
    {
        // Coba membuat koneksi ke database
        try {
            // Membuat objek PDO dengan DSN MySQL dan charset utf8mb4
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4",
                $this->username,
                $this->password
            );
            // Aktifkan mode error exception agar error query mudah terdeteksi
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Hasil query default berupa array asosiatif
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            // Kembalikan koneksi ke pemanggil
            return $pdo;
        } catch (PDOException $e) {
            // Jika gagal, hentikan program dan tampilkan pesan yang aman
            die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
        }
    }
}
