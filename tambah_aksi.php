<?php

//koneksi database
include 'koneksi.php';

//menangkap data yang di kirim dari form
$nama = $_POST['nama'];
$nim  = $_POST['nim'];
$jurusan  = $_POST['jurusan'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "insert into siswa(nama,nim,jurusan,alamat) values('$nama','$nim','$jurusan','$alamat')");

header("location:index.php");

?>