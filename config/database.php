<?php
// config/database.php

$host = "localhost";
$username = "root"; // Sesuaikan dengan username database kamu (bawaan XAMPP adalah root)
$password = "";     // Sesuaikan dengan password database kamu (bawaan XAMPP adalah kosong)
$database = "anon_db";

try {
    // Membuat koneksi database menggunakan PDO
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
    
    // Mengatur error mode ke Exception untuk kemudahan debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Jika gagal konek, tampilkan pesan error yang rapi
    die("Koneksi database gagal: " . $e->getMessage());
}
?>