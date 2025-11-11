<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=BBH+Sans+Bartle&family=Baskervville:ital,wght@0,400..700;1,400..700&family=Playwrite+DE+SAS:wght@100..400&display=swap"
        rel="stylesheet">
</head>

<body>
    <h1>Form Mahasiswa</h1>

    <form action="tambah_aksi.php" method="post">
        <table>
            <tr>
                <td><label for="kode">Kode Mahasiswa</label></td>
                <td><input type="text" id="kode" name="kode" required></td>
            </tr>
            <tr>
                <td><label for="nama">Nama Mahasiswa</label></td>
                <td><input type="text" id="nama" name="nama" required></td>
            </tr>
            <tr>
                <td><label for="nim">NIM</label></td>
                <td><input type="number" id="nim" name="nim" required></td>
            </tr>
            <tr>
                <td><label for="jurusan">Jurusan</label></td>
                <td><input type="text" id="jurusan" name="jurusan" required></td>
            </tr>
            <tr>
                <td><label for="alamat">Alamat</label></td>
                <td><textarea id="alamat" name="alamat" rows="3" required></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Kirim"></td>
            </tr>
        </table>
    </form>
</body>

</html>