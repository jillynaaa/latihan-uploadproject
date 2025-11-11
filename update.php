<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PHP CRUD KELAS XI RPL 2</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=BBH+Sans+Bartle&family=Baskervville:ital,wght@0,400..700;1,400..700&family=Playwrite+DE+SAS:wght@100..400&display=swap"
        rel="stylesheet">
</head>

<body>
    <h2>FORM MAHASISWA</h2>
    <br />
    <a href="index.php">Back</a>
    <br /><br />
    <h3>EDIT DATA SISWA</h3>

    <?php
    include 'koneksi.php';

    if (isset($_GET['id'])) {
        $id_siswa = $_GET['id'];

        $data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_siswa = '$id_siswa'");

        if (mysqli_num_rows($data) > 0) {
            while ($d = mysqli_fetch_array($data)) {
                ?>
                <form method="post" action="ubah.php">
                    <table>
                        <tr>
                            <td>Nama</td>
                            <td>
                                <input type="hidden" name="id_siswa" value="<?php echo $d['id_siswa']; ?>">
                                <input type="text" name="nama" value="<?php echo $d['nama']; ?>">
                            </td>
                        </tr>
                        <tr>
                            <td>NIM</td>
                            <td><input type="text" name="NIM" value="<?php echo $d['NIM']; ?>"></td>
                        </tr>
                        <tr>
                            <td>Jurusan</td>
                            <td><input type="text" name="jurusan" value="<?php echo $d['jurusan']; ?>"></td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td><input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td><input type="submit" value="SIMPAN"></td>
                        </tr>
                    </table>
                </form>
                <?php
            }
        } else {
            echo "<p>Data siswa tidak ditemukan!</p>";
        }
    } else {
        echo "<p>ID siswa tidak ditemukan di URL!</p>";
    }
    ?>
</body>

</html>