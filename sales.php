<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Sales</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
include "koneksi.php"; // Menggunakan file koneksi.php

// Proses Form Submission
// Proses Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_sales = $_POST["nama_sales"];
    $no_sales_input = $_POST["no_sales"];

    // Validasi data
    if (empty($nama_sales) || empty($no_sales_input)) {
        echo "<div class='alert alert-danger'>Semua kolom harus diisi.</div>";
    } elseif (substr($no_sales_input, 0, 1) !== '8') {
        echo "<div class='alert alert-danger'>Nomor Sales harus dimulai dengan angka 8.</div>";
    } elseif (!preg_match('/^\d{9,12}$/', $no_sales_input)) {
        echo "<div class='alert alert-danger'>Nomor Telepon harus terdiri dari 10 hingga 13 digit (+62/0 Sudah Termasuk 1 Digit).</div>";
    } else {
        // Template 62 untuk nomor sales
        $template_62 = "62";

        // Memastikan nomor sales dimulai dengan template 62
        $no_sales = $template_62 . $no_sales_input;

        // Query untuk menambahkan data sales ke database
        $sql = "INSERT INTO sales (nama_sales, no_sales) VALUES ('$nama_sales', '$no_sales')";

        if (mysqli_query($koneksi, $sql)) {
            echo "<div class='alert alert-success'>Data Sales berhasil ditambahkan.</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . $sql . "<br>" . mysqli_error($koneksi) . "</div>";
        }
    }
}


// Query untuk menampilkan data sales
$sql_select = "SELECT * FROM sales";
$result = mysqli_query($koneksi, $sql_select);
?>

<!-- Formulir Tambah Sales -->

<div class="container">
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label for="nama_sales">Nama Sales:</label>
            <input type="text" class="form-control" name="nama_sales" id="nama_sales" >
        </div>

        <div class="form-group">
            <label for="no_sales">Nomor Sales:</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">+62</span>
                </div>
                <input type="text" class="form-control" name="no_sales" id="no_sales" >
            </div>
        </div>

        <button type="submit" class="btn btn-primary" name="tambah_sales">Tambah Sales</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>

    <!-- Tabel Menampilkan Data Sales -->
    <?php
    if (mysqli_num_rows($result) > 0) {
        echo "<table class='table'>";
        echo "<thead><tr><th>ID</th><th>Nama Sales</th><th>Nomor Sales</th><th>Aksi</th></tr></thead><tbody>";

        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['nama_sales']}</td>";
            echo "<td>{$row['no_sales']}</td>";
            echo "<td>
                    <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='hapus_sales.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirmDelete()'>Hapus</a>
                </td>";
            echo "</tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "Tidak ada data sales.";
    }
    ?>
</div>
<script>
function confirmDelete() {
    return confirm("Anda yakin ingin menghapus data ini?");
}
</script>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
