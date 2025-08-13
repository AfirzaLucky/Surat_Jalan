<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id_sales_to_delete = $_GET['id'];

    // Query untuk menghapus data sales berdasarkan ID
    $sql_delete = "DELETE FROM sales WHERE id = '$id_sales_to_delete'";
    
    if (mysqli_query($koneksi, $sql_delete)) {
        header("Location: tambah.php"); // Redirect kembali ke halaman utama setelah penghapusan berhasil
        exit();
    } else {
        echo "Error: " . $sql_delete . "<br>" . mysqli_error($koneksi);
    }
} else {
    echo "Akses tidak valid.";
}
?>
