<?php
// Membuat objek koneksi baru ke MySQL.
// Parameter: ('nama_host', 'username_mysql', 'password_mysql', 'nama_database')
$conn = new mysqli('localhost', 'root', '', 'latxi');

// Mengecek apakah koneksi mengalami error.
// $conn->connect_error otomatis berisi pesan error kalau gagal nyambung.
if ($conn->connect_error) {
    // die() menghentikan seluruh program dan menampilkan pesan error.
    die("ERROR: " . $conn->connect_error);
}
?>  