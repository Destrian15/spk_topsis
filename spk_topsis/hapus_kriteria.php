<?php
include 'config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Menghapus data berdasarkan ID (mencoba kedua nama kolom yang mungkin digunakan)
    $query = mysqli_query($conn, "DELETE FROM kriteria WHERE id_kriteria = '$id' OR id_kcriteria = '$id'");

    if ($query) {
        echo "<script>alert('Kriteria berhasil dihapus!'); window.location='kriteria.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "'); window.location='kriteria.php';</script>";
    }
} else {
    header("Location: kriteria.php");
}
?>