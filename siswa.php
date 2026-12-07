
<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa - SIAKAD</title>
<style>
body {
    font-family: Arial;
    background: #f0f4f8;
    margin: 0;
}
header {
    background: #1565c0;
    color: white;
    padding: 20px;
}
.container {
    padding: 30px;
}
.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}
th {
    background: #1565c0;
    color: white;
}
</style>
</head>
<body>

<header>
    <h2>SIAKAD SEKOLAH</h2>
    <p>Menu Data Siswa</p>
</header>

<div class="container">
    <div class="card">
        <h2>Data Siswa</h2>
        <p>Halaman pengelolaan data siswa sekolah.</p>

        <table>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
            </tr>
            <tr>
                <td colspan="5" align="center">
                    Belum ada data siswa
                </td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
