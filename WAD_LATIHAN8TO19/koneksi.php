<?php
 $host = "localhost";
 $user = "root";
 $password = "";
 $db = "demo_ajax";

 $mysqli = new mysqli($host, $user, $password, $db);

if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}
?>