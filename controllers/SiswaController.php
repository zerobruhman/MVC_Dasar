<?php
require_once "models/Siswa.php";

$data = ambilsemuaSiswa();

if (isset($_POST['kirim'])) {
    $nama = $_POST['nama'] ?? "";
    $umur = $_POST['umur'] ?? "";

    if (trim($nama) === "") {
        $error = "Nama harus di isi!";
    }
    elseif ($umur === "") {
        $error = "Umur harus di isi!";
    }
    elseif (!is_numeric($umur)) {
        $error = "Umur harus berupa angka!";
    } 
    elseif ($umur < 5 || $umur > 50) {
        $error = "Umur tidak masuk akal!";
    }
    if (!isset($error)) {
        buatSiswa($nama, $umur);
        header("Location: index.php");
        exit;
    }
}
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    hapusSiswa($id);
    header("Location: index.php");
    exit;
}
?>