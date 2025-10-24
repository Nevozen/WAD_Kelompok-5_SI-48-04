<!-- action_pola_post.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka = $_POST['angka'];
    
    echo "1 ";
    for ($i = 2; $i < $angka; $i++) {
        echo "* ";
    }
    echo $angka;
} else {
    echo "Metode tidak valid";
}
?>