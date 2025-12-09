<?php
// Buku.php
require_once 'Database.php';

class Buku {
    // Properti koneksi database dan nama tabel
    private $conn;
    private $table_name = "buku";

    // Properti objek
    public $id;
    public $judul;
    public $penulis;
    public $tahun_terbit;

    // Konstruktor dengan $db sebagai koneksi database
    public function __construct($db) {
        $this->conn = $db;
    }

    // Metode untuk membaca semua data buku
    public function read() {
        // Query select semua
        $query = "SELECT id, judul, penulis, tahun_terbit
                  FROM " . $this->table_name . "
                  ORDER BY tahun_terbit DESC";
        
        // Persiapan statement query
        $stmt = $this->conn->prepare($query);

        // Eksekusi query
        $stmt->execute();

        return $stmt;
    }
}
?>