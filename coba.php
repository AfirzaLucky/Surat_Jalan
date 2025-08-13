<?php
// Nomor WhatsApp yang akan diirimkan pesan
$nomor1 = "628115587775";
$nomor2 = "628113168978";
$nomor3 = "6285780654548";

// Pesan yang akan dikirim
$pesan = "Halo kami dari PT Suri Tani Pemuka, Mengirim pesan kepada Anda.";

// List Data 3
$list3 = array(
    "City 1" => "New York",
    "City 2" => "London",
    "City 3" => "Tokyo",
    "City 4" => "Paris",
    "City 5" => "Sydney"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Broadcast WhatsApp</title>
</head>

<body>
    <h2>List Data 3:</h2>
    <ul>
        <?php
        foreach ($list3 as $key => $value) {
            echo "<li>$key: $value</li>";
        }
        ?>
    </ul>

    <button onclick="broadcastWhatsApp()">Kirim Broadcast WhatsApp</button>

    <script>
        function broadcastWhatsApp() {
            // Nomor-nomor WhatsApp yang akan diirimkan pesan
            var nomor1 = "628115587775";
            var nomor2 = "628113168978";
            var nomor3 = "6285780654548";

            // Pesan yang akan dikirim
            var pesan = "Halo kami dari PT Suri Tani Pemuka, Mengirim pesan kepada Anda.";

            // Buat tautan WhatsApp
            var link1 = "https://wa.me/" + nomor1 + "?text=" + encodeURIComponent(pesan);
            var link2 = "https://wa.me/" + nomor2 + "?text=" + encodeURIComponent(pesan);
            var link3 = "https://wa.me/" + nomor3 + "?text=" + encodeURIComponent(pesan);

            // Buka tautan ke aplikasi WhatsApp
            window.open(link1, "_blank");
            window.open(link2, "_blank");
            window.open(link3, "_blank");
        }
    </script>
</body>

</html>
