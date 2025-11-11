<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=BBH+Sans+Bartle&family=Baskervville:ital,wght@0,400..700;1,400..700&family=Playwrite+DE+SAS:wght@100..400&display=swap"
        rel="stylesheet">
</head>

<body>
    <a href="tambah.php"> + FORM SISWA</a>
    <br /><br />

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        include 'koneksi.php';

        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM siswa");
        while ($d = mysqli_fetch_array($data)) {
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['NIM']; ?></td>
                <td><?php echo $d['jurusan']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td>
                    <a href="update.php?id=<?php echo $d['id_siswa']; ?>">UPDATE</a> |
                    <a href="delete.php?id_siswa=<?php echo $d['id_siswa']; ?>"
                        onclick="return confirm('Yakin hapus data ini?')">
                        DELETE
                    </a>
                </td>

            </tr>
            <?php
        }
        ?>
    </table>
</body>

</html>