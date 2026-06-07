<?php
$host       = "localhost";
$user       = "root"; // sesuaikan dengan user database kamu
$pass       = "";     // sesuaikan dengan password database kamu
$db         = "db_kampus";

$koneksi    = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) { // cek koneksi
    die("Tidak bisa terkoneksi ke database");
}
?>