
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "siakad_sekolah";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
