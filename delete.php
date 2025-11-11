<?php
include 'koneksi.php';

// Cek apakah ada id_siswa di URL
if (isset($_GET['id_siswa'])) {
    $id_siswa = $_GET['id_siswa'];

    // Jalankan query hapus
    $query = "DELETE FROM siswa WHERE id_siswa='$id_siswa'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal hapus data: " . mysqli_error($koneksi);
    }
} else {
    echo "id_siswa tidak ditemukan di URL!";
}
?>