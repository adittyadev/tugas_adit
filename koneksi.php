<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "lalala";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi datbase gagal: " . mysqli_connect_error());
}
