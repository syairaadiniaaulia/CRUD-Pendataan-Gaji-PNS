<?php 
require 'koneksi.php'; // Menghubungkan ke database menggunakan file koneksi.php

$id = $_GET['id']; // Mengambil nilai ID dari URL (misal: edit.php?id=5)
$data = mysqli_query($conn, "SELECT * FROM gajipns WHERE id='$id'"); // Query untuk mengambil data lama berdasarkan ID
$row = mysqli_fetch_assoc($data); // Mengubah hasil query menjadi array asosiatif agar bisa dipakai di form
?>

<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="style.css"> <!-- File CSS -->
</head>
<body>

<div class="container">
    <h1>Edit Data</h1>

    <!-- Form edit data, isi inputnya otomatis terisi data lama -->
    <form action="editproses.php" method="POST">

        <!-- Input hidden untuk mengirim ID (supaya tahu baris mana yang mau diedit) -->
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>Nama</label>
        <!-- value="" berisi data lama dari database -->
        <input type="text" name="nama" value="<?= $row['nama_anggota'] ?>">

        <label>Jabatan</label>
        <input type="text" name="jabatan" value="<?= $row['jabatan'] ?>">

        <label>Partai</label>
        <input type="text" name="partai" value="<?= $row['partai'] ?>">

        <label>Gaji</label>
        <input type="text" name="gaji" value="<?= $row['gaji_pokok'] ?>">

        <label>Tunjangan Rumah</label>
        <input type="text" name="rumah" value="<?= $row['tunjangan_rumah'] ?>">

        <label>Tunjangan Transport</label>
        <input type="text" name="transport" value="<?= $row['tunjangan_transportasi'] ?>">

        <label>Tunjangan Jabatan</label>
        <input type="text" name="tjabatan" value="<?= $row['tunjangan_jabatan'] ?>">

        <button type="submit">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>