<?php
include 'koneksi.php';

// Pastikan ada parameter id
if (isset($_GET['Id'])) {

    // Ambil ID dengan aman
    $id = intval($_GET['Id']);

    // Hapus data berdasarkan ID
    mysqli_query($conn, "DELETE FROM alumnistella WHERE Id_Alumni = $id");

    // Menyusun ulang ID agar urut lagi dari 1
    mysqli_query($conn, "SET @num := 0");
    mysqli_query($conn, "UPDATE alumnistella SET Id_Alumni = (@num := @num + 1) ORDER BY Id_Alumni");

    // Reset auto increment agar melanjutkan dari ID terakhir
    mysqli_query($conn, "ALTER TABLE alumnistella AUTO_INCREMENT = 1");
}

// Kembali ke halaman utama
header("Location: index.php");
exit;
?>
