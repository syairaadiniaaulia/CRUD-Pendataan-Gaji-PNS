<?php
require 'koneksi.php'; // Koneksi database

$id = $_GET['id']; // Ambil ID dari URL

// Menghapus data sesuai ID
$delete = mysqli_query($conn, "DELETE FROM gajipns WHERE id='$id'");

// Jika berhasil, kembali ke halaman utama
if ($delete) {
    header('location:index.php');
}
?>
