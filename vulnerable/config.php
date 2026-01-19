<?php
// Konfigurasi Database Vulnerable
$db_host = 'localhost';
$db_user = 'root';
$db_pass = ''; 
$db_name = 'db_vulnerable';
$db_port = 3307;

// Koneksi menggunakan MySQLi prosedural
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

if (!$conn) {
    die("<div class='alert alert-danger'>Koneksi Database Gagal: " . mysqli_connect_error() . "</div>");
}
