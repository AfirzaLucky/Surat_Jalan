<?php
include('koneksi.php');
$query_sales = "SELECT * FROM `sales`";
$hasil_sales = mysqli_query($koneksi, $query_sales);

$query = "SELECT * FROM `nama_tabel`";
$hasil = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Laporan</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            padding: 20px;
        }

        .logo-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo {
            max-width: 100px;
        }

        .logo-text {
            font-size: 30px;
            font-weight: bold;
            margin: 0;
        }

        label {
            margin-top: 10px;
        }

        /* Additional styles can be added as needed */

        .scroll-btn {
            position: fixed;
            bottom: 20px;
            display: none;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px;
            cursor: pointer;
        }
        .scroll-top {
            position: fixed;
            bottom: 80px;
            display: none;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px;
            cursor: pointer;
        }
        #scrollToTopBtn {
            right: 20px;
        }

        #scrollToBottomBtn {
            right: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo-container">
            <img src="japfa.png" alt="Japfa Logo" class="logo">
            <p class="logo-text">Data Pengiriman</p>
            <img src="stp.png" alt="STP Logo" class="logo">
        </div>
        <div class="form-group">
            <label for="search">Cari Nama Customer:</label>
            <input type="text" class="form-control" id="search" name="search" placeholder="Masukkan Nama Customer">
        </div>
        
        <button id="scrollToTopBtn" class="scroll-top" onclick="scrollToTop()">Top</button>
        <button id="scrollToBottomBtn" class="scroll-btn" onclick="scrollToBottom()">Down</button>
        <button type="button" class="btn btn-primary" onclick="checkAll()">Check All</button>
        <button type="button" class="btn btn-danger" onclick="uncheckAll()">Uncheck All</button>
        <button type="button" class="btn btn-primary" onclick="validateAndSubmit()">Kirim</button>
        <a href="sales.php" class="btn btn-primary">Sales</a>
        
            
        <form action="proses_checkbox.php" method="post">
            <!-- Hapus dropdown nomor dan nama sales -->
            <input type="hidden" id="selected_whatsapp_number" name="selected_whatsapp_number">
            <table class="table mt-4">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col"></th>
                        <th scope="col">Nama customer</th>
                        <th scope="col">Nomor Polisi</th>
                        <th scope="col">No kontainer</th>
                        <th scope="col">Material Description</th>
                        <th scope="col">Quantity DO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
                        <tr>
                            <td><input type="checkbox" name="selected_data[]" value="<?= $row['id']; ?>" data-customer="<?= $row['Nama_Customer']; ?>"></td>
                            <td><?= $row['Nama_Customer']; ?></td>
                            <td><?= $row['Nopol_Kendaraan']; ?></td>
                            <td><?= $row['No_Container']; ?></td>
                            <td><?= $row['Material_Description']; ?></td>
                            <td><?= $row['Quantity_DO_UoM']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <script>

            window.onscroll = function () {
            var scrollToTopBtn = document.getElementById("scrollToTopBtn");
            var scrollToBottomBtn = document.getElementById("scrollToBottomBtn");

            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                scrollToTopBtn.style.display = "block";
                scrollToBottomBtn.style.display = "block";
            } else {
                scrollToTopBtn.style.display = "none";
                scrollToBottomBtn.style.display = "none";
            }
        };

        // Scroll to top function
        function scrollToTop() {
            document.body.scrollTop = 0; // For Safari
            document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE, and Opera
        }

        // Scroll to bottom function
        function scrollToBottom() {
            window.scrollTo(0, document.body.scrollHeight);
        }
                function checkAll() {
                    var checkboxes = document.getElementsByName('selected_data[]');
                    for (var i = 0; i < checkboxes.length; i++) {
                        checkboxes[i].checked = true;
                    }
                    changeRowColor();
                }

                function uncheckAll() {
                    var checkboxes = document.getElementsByName('selected_data[]');
                    for (var i = 0; i < checkboxes.length; i++) {
                        checkboxes[i].checked = false;
                    }
                    changeRowColor();
                }
                function validateAndSubmit() {
                    // Validasi minimal satu data terpilih
                    var checkboxes = document.getElementsByName('selected_data[]');
                    var selectedData = [];

                    for (var i = 0; i < checkboxes.length; i++) {
                        if (checkboxes[i].checked) {
                            selectedData.push({
                                id: checkboxes[i].value,
                                customer: checkboxes[i].getAttribute('data-customer')
                            });
                        }
                    }

                    if (selectedData.length === 0) {
                        alert("Pilih setidaknya satu data terlebih dahulu.");
                        return;
                    }

                    // Set nomor dan nama sales dalam input hidden
                    document.getElementById("selected_whatsapp_number").value = selectedData[0].customer;

                    // Konfirmasi pengiriman
                    var confirmSubmission = confirm("Apakah Anda yakin ingin mengirim data terpilih?");
                    if (confirmSubmission) {
                        // Submit formulir
                        document.forms[0].submit();
                    }
                }

                // Menangani peristiwa ceklis
                document.addEventListener("DOMContentLoaded", function () {
                    var checkboxes = document.getElementsByName('selected_data[]');

                    checkboxes.forEach(function (checkbox) {
                        checkbox.addEventListener('change', function () {
                            var customerName = this.getAttribute('data-customer');
                            var checkboxesWithSameName = document.querySelectorAll('[data-customer="' + customerName + '"]');

                            checkboxesWithSameName.forEach(function (checkbox) {
                                checkbox.checked = this.checked;
                            }.bind(this));

                            changeRowColor();
                        });
                    });

                    var searchInput = document.getElementById("search");

                    searchInput.addEventListener('input', function () {
                        filterCustomers();
                    });

                    function filterCustomers() {
                        var searchInput = document.getElementById("search").value.toLowerCase();
                        var checkboxes = document.getElementsByName('selected_data[]');

                        checkboxes.forEach(function (checkbox) {
                            var customerName = checkbox.getAttribute('data-customer').toLowerCase();
                            var isVisible = customerName.includes(searchInput);

                            checkbox.closest('tr').style.display = isVisible ? '' : 'none';
                        });
                    }

                    function changeRowColor() {
                        var checkboxes = document.getElementsByName('selected_data[]');

                        checkboxes.forEach(function (checkbox) {
                            var row = checkbox.closest('tr');
                            if (checkbox.checked) {
                                row.style.backgroundColor = '#4CAF50'; // Warna hijau jika dicentang
                            } else {
                                row.style.backgroundColor = ''; // Kembalikan warna default jika tidak dicentang
                            }
                        });
                    }
                });

            </script>
        </form>
    </div>
    <form action="upload.php" method="post" enctype="multipart/form-data" class="mt-3">
            <div class="form-group">
                <label for="file">Pilih file CSV:</label>
                <input type="file" class="form-control-file" name="file" id="file" accept=".csv" required>
            </div>
            <button type="submit" class="btn btn-success" name="upload">Upload</button>
        </form>
    <!-- Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    
</body>

</html>
