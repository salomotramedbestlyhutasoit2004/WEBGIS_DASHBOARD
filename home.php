<?php
include "session.php";
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Beranda Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Selamat Datang, <?php echo $_SESSION['nama_lengkap']; ?>!</h2>
        <p style="text-align:center;">
            <a href="input_data.php" class="btn">Tambah Anggota Baru</a> 
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </p>
        
        <h3>Daftar Anggota Perpustakaan</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Tempat, Tgl Lahir</th>
                <th>Alamat</th>
                <th>No. Telepon</th>
                <th>Jenis Anggota</th>
            </tr>
            <?php
            $no = 1;
            $ambildata = mysqli_query($koneksi, "SELECT * FROM anggota_perpus ORDER BY id DESC");
            while ($tampil = mysqli_fetch_array($ambildata)){
                echo "<tr>
                    <td>$no</td>
                    <td>{$tampil['username']}</td>
                    <td>{$tampil['nama_lengkap']}</td>
                    <td>{$tampil['tempat_lahir']}, {$tampil['tanggal_lahir']}</td>
                    <td>{$tampil['alamat']}</td>
                    <td>{$tampil['no_telepon']}</td>
                    <td>{$tampil['jenis_keanggotaan']}</td>
                </tr>";
                $no++;
            }
            ?>
        </table>
    </div>
</body>
</html>