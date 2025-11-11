


<?php

include 'koneksi.php';

$id_siswa = $_POST['id_siswa']; 
$nama = $_POST['nama'];
$nim = $_POST['NIM'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

$query = mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', nim='$nim', jurusan='$jurusan', alamat='$alamat' WHERE id_siswa='$id_siswa'");

if ($query) {
    header("location:index.php");
} else {
    echo "Gagal update: " . mysqli_error($koneksi);
}

header("location:index.php");

?>
