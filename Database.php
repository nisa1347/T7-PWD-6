<?php
// db.php

class Database {
    private $host = "localhost";
    private $db_name = "perpustakaan_db";
    private $username = "root"; // Ganti dengan username database Anda
    private $password = "";     // Ganti dengan password database Anda
    public $conn;

    // Metode untuk koneksi ke database
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Mengatur encoding ke utf8
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Kesalahan koneksi: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>