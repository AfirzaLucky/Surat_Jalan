<?php
include "koneksi.php";

// Ambil parameter id dari URL
$id = $_GET["id"];

// Query untuk mendapatkan data sales berdasarkan id
$sql_select = "SELECT * FROM sales WHERE id = $id";
$result = mysqli_query($koneksi, $sql_select);

// Inisialisasi variabel dengan data yang sudah ada
$nama_sales_existing = "";
$no_sales_existing = "";

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $nama_sales_existing = $row["nama_sales"];
    $no_sales_existing = substr($row["no_sales"], 2); // Hapus "62" dari awal
}

// Proses Form Submission untuk Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_sales_update = $_POST["nama_sales"];
    $no_sales_input_update = $_POST["no_sales"];

    // Validasi data (sesuai kebutuhan)
    // ...

    // Template 62 untuk nomor sales
    $template_62 = "62";

    // Memastikan nomor sales dimulai dengan template 62
    $no_sales_update = $template_62 . $no_sales_input_update;

    // Query untuk melakukan update data sales ke database
    $sql_update = "UPDATE sales SET nama_sales='$nama_sales_update', no_sales='$no_sales_update' WHERE id=$id";

    if (mysqli_query($koneksi, $sql_update)) {
        echo "<div class='alert alert-success'>Data Sales berhasil diupdate.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $sql_update . "<br>" . mysqli_error($koneksi) . "</div>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sales</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <h2>Edit Data Sales</h2>
    
    <!-- Formulir Edit Sales -->
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id=$id"); ?>">
        <div class="form-group">
            <label for="nama_sales">Nama Sales:</label>
            <input type="text" class="form-control" name="nama_sales" id="nama_sales" value="<?php echo $nama_sales_existing; ?>">
        </div>

        <div class="form-group">
            <label for="no_sales">Nomor Sales:</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">+62</span>
                </div>
                <input type="text" class="form-control" name="no_sales" id="no_sales" value="<?php echo $no_sales_existing; ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary" name="update_sales">Update Sales</button>
        <a href="tambah.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
