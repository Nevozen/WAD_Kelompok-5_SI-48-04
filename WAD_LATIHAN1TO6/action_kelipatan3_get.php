<!-- action_kelipatan3_get.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $angka = $_GET['angka'];
    
    if ($angka % 3 == 0) {
        echo $angka . " adalah bilangan kelipatan 3";
    } else {
        echo $angka . " adalah bilangan bukan kelipatan 3";
    }
} else {
    echo "Metode tidak valid";
}
?>