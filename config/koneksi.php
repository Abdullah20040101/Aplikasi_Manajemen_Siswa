<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "praktikum"; // Pastikan nama databasenya benar

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Error: " . mysqli_connect_error());
}
?>