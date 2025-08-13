<?php
include('koneksi.php');
$query_sales = "SELECT * FROM `sales`";
$hasil_sales = mysqli_query($koneksi, $query_sales);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pilihan</title>

    <!-- Add Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .sent-data {
            background-color: #c8e6c9; /* Warna hijau */
        }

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
    <a href="index.php" class="btn btn-secondary">Kembali</a>
    <?php
    // Proses jika formulir dikirimkan
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $whatsappNumber = isset($_GET['whatsapp_number']) ? $_GET['whatsapp_number'] : '';
        if (isset($_POST['selected_data']) && is_array($_POST['selected_data'])) {
            // Inisialisasi array untuk menyimpan data yang akan ditampilkan
            $selectedDataToShow = array();

            // Menggunakan GROUP BY untuk mengambil satu data untuk setiap kelompok
            $selected_ids = implode(',', $_POST['selected_data']);
            $query = "SELECT Nama_Customer, Nopol_Kendaraan, No_Container, GROUP_CONCAT(Quotation_SO_UoM) AS Quotation_SO_UoM, GROUP_CONCAT(Material_Description) AS Material_Descriptions FROM nama_tabel WHERE id IN ($selected_ids) GROUP BY Nama_Customer, Nopol_Kendaraan, No_Container";
            $hasil = mysqli_query($koneksi, $query);

            // Tampilkan hasil
            echo "<div class='container'>";
            $counter = 1;
            while ($row = mysqli_fetch_assoc($hasil)) {
                echo "<h2>Data $counter:</h2>";
                echo "<div class='card'>";
                echo "<div id='cardBody$counter' class='card-body'>"; // Tambahkan id 'cardBody$counter' di sini
                echo "<h5 class='card-title'>Nama Customer: " . $row['Nama_Customer'] . "</h5>";
                echo "<p class='card-text'>Nomor Polisi: " . $row['Nopol_Kendaraan'] . "</p>";
                echo "<p class='card-text'>Nomor Kontainer: " . $row['No_Container'] . "</p>";

                // Pisahkan Material Description dan Quantity DO
                $materialDescriptions = explode(',', $row['Material_Descriptions']);
                $quantity_so_uom = explode(',', $row['Quotation_SO_UoM']);
                $materialQuantityArray = array();
                $total_beban = 0;

                // Tampilkan hasil Material Description dan Quantity DO yang unik
                for ($i = 0; $i < count($materialDescriptions); $i++) {
                    // Mengganti tanda titik (.) dengan string kosong
                    $quantity_so_uom[$i] = str_replace('.', '', $quantity_so_uom[$i]);

                    // Menambahkan ke total beban
                    $total_beban += $quantity_so_uom[$i];

                    // Tampilkan hasil Material Description & Quantity
                    echo "<p class='card-text'>Material Description & Quantity: " . $materialDescriptions[$i] . " (" . $quantity_so_uom[$i] . ")</p>";

                    // Menambahkan ke array untuk pesan WhatsApp
                    $materialQuantityArray[] = $materialDescriptions[$i] . " (" . $quantity_so_uom[$i] . ")";
                }
                echo "<p class='card-text'>Total Beban: " . $total_beban . " KG" . "</p>";

                // Dropdown Sales
                echo "<div class='form-group'>";
                echo "<label for='salesSelect$counter'>Pilih Sales:</label>";
                echo "<select id='salesSelect$counter' class='form-control'>";

                // Reset hasil_sales
                mysqli_data_seek($hasil_sales, 0);

                while ($sales_row = mysqli_fetch_assoc($hasil_sales)) {
                    echo "<option value='" . $sales_row["no_sales"] . "'>" . $sales_row["nama_sales"] . "</option>";
                }
                echo "</select>";
                echo "</div>";

                $materialQuantityString = implode(', ', $materialQuantityArray);
                // Tambahkan link WhatsApp dengan pesan yang diinginkan
                echo "<button class='btn btn-primary' onclick='openWhatsApp(\"$whatsappNumber\", $counter, \"" . $row['Nama_Customer'] . "\", \"" . $row['Nopol_Kendaraan'] . "\", \"" . $row['No_Container'] . "\", \"" . $materialQuantityString . "\", \"" . $total_beban . "\")'>Kirim pesan WhatsApp</button>";

                echo "</div>"; // card-body
                echo "</div>"; // card
                echo "<hr>";
                $counter++;
            }
            echo "</div>"; // container
        } else {
            echo "Tidak ada data yang dipilih.";
        }
    } else {
        echo "Akses tidak sah.";
    }
    ?>
    <button id="scrollToTopBtn" class="scroll-top" onclick="scrollToTop()">Top</button>
    <button id="scrollToBottomBtn" class="scroll-btn" onclick="scrollToBottom()">Down</button>
    <button id="sendAllWhatsAppBtn" class="btn btn-primary">Kirim Semua Pesan WhatsApp</button>

    <!-- Add Bootstrap JS and Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        function formatNumberWithDot(number) {
        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function openWhatsApp(whatsappNumber, counter, namaCustomer, nomorPolisi, nomorKontainer, materialQuantityString, totalBeban) {
        var selectedSales = document.getElementById("salesSelect" + counter);
        var selectedSalesValue = selectedSales.options[selectedSales.selectedIndex].value;

        // Ganti pesan sesuai kebutuhan
        var message = encodeURIComponent("Halo kami dari PT Suri Tani Pemuka, Mengirim orderan kepada anda:\n" +
            "Nama Customer: " + namaCustomer + "\n" +
            "Nomor Polisi: " + nomorPolisi + "\n" +
            "Nomor Kontainer: " + nomorKontainer + "\n" +
            "Material Description & Quantity: " + materialQuantityString + "\n" +
            "Total Beban: " + formatNumberWithDot(totalBeban) + " KG");

        // Buka chat WhatsApp dengan sales yang dipilih
        window.open("https://wa.me/" + selectedSalesValue + "?text=" + message, "_blank");

        // Tambahkan class 'sent-data' pada card-body setelah mengirim pesan
        var cardBody = document.querySelector('#cardBody' + counter);
        if (cardBody) {
            cardBody.classList.add('sent-data');
        }
    }

        function sendWhatsAppRecursive(counter) {
            if (counter <= <?php echo $counter; ?>) {
                var namaCustomer = "<?php echo addslashes($row['Nama_Customer']); ?>";
                var nomorPolisi = "<?php echo addslashes($row['Nopol_Kendaraan']); ?>";
                var nomorKontainer = "<?php echo addslashes($row['No_Container']); ?>";
                var materialQuantityString = "<?php echo addslashes($materialQuantityString); ?>";
                var totalBeban = "<?php echo addslashes($total_beban); ?>";

                openWhatsApp("<?php echo $whatsappNumber; ?>", counter, namaCustomer, nomorPolisi, nomorKontainer, materialQuantityString, totalBeban);

                // Menunggu sebentar sebelum melanjutkan ke baris berikutnya (500ms dalam contoh ini)
                setTimeout(function () {
                    sendWhatsAppRecursive(counter + 1);
                }, 500);
            }
        }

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
    </script>
</body>

</html>
