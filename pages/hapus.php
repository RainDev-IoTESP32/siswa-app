<?php
include 'config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: ../index.php');
    exit;
}

$cek = mysqli_query($koneksi, "SELECT id FROM siswa WHERE id = $id");

if (mysqli_num_rows($cek) === 0) {
    header('Location: ../index.php');
    exit;
}

if (mysqli_query($koneksi, "DELETE FROM siswa WHERE id = $id")) {
    header('Location: ../index.php?pesan=hapus');
    exit;
} else {
    die('Gagal menghapus: ' . mysqli_error($koneksi));
}
?>