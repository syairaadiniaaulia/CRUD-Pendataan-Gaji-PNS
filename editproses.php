<?php
require 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$jabatan = $_POST['jabatan'];
$partai = $_POST['partai'];
$gaji = $_POST['gaji'];
$rumah = $_POST['rumah'];
$transport = $_POST['transport'];
$tjabatan = $_POST['tjabatan'];

$update = mysqli_query($conn,"
    UPDATE gajipns SET
        nama_anggota = '$nama',
        jabatan = '$jabatan',
        partai = '$partai',
        gaji_pokok = '$gaji',
        tunjangan_rumah = '$rumah',
        tunjangan_transportasi = '$transport',
        tunjangan_jabatan = '$tjabatan'
    WHERE id = '$id'
");

if ($update) {
    header('location:index.php');
}
?>