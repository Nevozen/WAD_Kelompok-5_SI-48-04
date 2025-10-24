<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka = $_POST['angka'];
    
    if ($angka % 2 == 0) {
        echo $angka . " adalah bilangan genap";
    } else {
        echo $angka . " adalah bilangan ganjil";
    }
} else {
    echo "Metode tidak valid";
}
?>