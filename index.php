<?php 
require 'koneksi.php';
?>
<html>
<head>
    <title>Pendataan Gaji PNS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>PENDATAAN GAJI PNS</h1>

    <form action="input.php" method="POST">
        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Jabatan</label>
        <input type="text" name="jabatan" required>

        <label>Partai</label>
        <input type="text" name="partai" required>

        <label>Gaji</label>
        <input type="number" name="gaji" required>

        <label>Tunjangan Rumah</label>
        <input type="number" name="rumah" required>

        <label>Tunjangan Transport</label>
        <input type="number" name="transport" required>

        <label>Tunjangan Jabatan</label>
        <input type="number" name="tjabatan" required>

        <button type="submit">Tambah Data</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Partai</th>
                <th>Gaji</th>
                <th>Tunjangan Rumah</th>
                <th>Tunjangan Transport</th>
                <th>Tunjangan Jabatan</th>
                <th>Edit</th>
                <th>Hapus</th>
            </tr> 
        </thead>
        <tbody>
            <?php
            $no = 1;
            $data = mysqli_query($conn, "SELECT * FROM gajipns");

            while ($list = mysqli_fetch_array($data)) {
                echo "
                <tr>
                    <td>$no</td>
                    <td>{$list['nama_anggota']}</td>
                    <td>{$list['jabatan']}</td>
                    <td>{$list['partai']}</td>
                    <td>{$list['gaji_pokok']}</td>
                    <td>{$list['tunjangan_rumah']}</td>
                    <td>{$list['tunjangan_transportasi']}</td>
                    <td>{$list['tunjangan_jabatan']}</td>

                    <td><a class='btn-edit' href='edit.php?id={$list['id']}'>Edit</a></td>
                    <td><a class='btn-hapus' href='delete.php?id={$list['id']}'>Hapus</a></td>
                </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>