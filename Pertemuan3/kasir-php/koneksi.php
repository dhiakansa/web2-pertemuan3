<?php
// Mulai session agar bisa digunakan di semua halaman
session_start();

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "dbphp");

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
