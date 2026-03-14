<?php
require 'koneksi.php'; // Menghubungkan file koneksi agar bisa akses $conn

// Mengambil data dari form method POST
$nama = $_POST['nama'];       // Ambil nilai input dengan name="nama"
$jabatan = $_POST['jabatan']; // Ambil nilai input dengan name="jabatan"
$partai = $_POST['partai'];
$gaji = $_POST['gaji'];       // Ambil nilai input dengan name="gaji"
$rumah = $_POST['rumah'];     // Ambil nilai input dengan name="rumah"
$transport = $_POST['transport'];
$tjabatan = $_POST['tjabatan']; // Ambil nilai input dengan name="tjabatan"

// Query untuk menambah data ke tabel gajipns
// NULL digunakan untuk kolom id karena auto increment
$create = mysqli_query($conn,"INSERT INTO gajipns (nama_anggota, jabatan, partai, gaji_pokok, tunjangan_rumah, tunjangan_transportasi, tunjangan_jabatan)
    VALUES 
    ('$nama', '$jabatan', '$partai', '$gaji', '$rumah', '$transport', '$tjabatan')
");


// Jika query berhasil dijalankan
if ($create) {
    header('location:index.php'); // Redirect kembali ke halaman utama
}
?>