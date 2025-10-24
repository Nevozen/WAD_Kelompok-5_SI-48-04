<!-- action_pola_get.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $angka = $_GET['angka'];
    
    echo "* ";
    for ($i = 2; $i < $angka; $i++) {
        echo $i . " ";
    }
    echo "*";
} else {
    echo "Metode tidak valid";
}
?>