<?php
require_once "config/koneksi.php";

function ambilsemuaSiswa(){
    global $koneksi;

    $hasil = mysqli_query($koneksi, "SELECT * FROM Siswa");
    return $hasil;
}
function buatSiswa($nama, $umur){
    global $koneksi;

    $pernyataan = mysqli_prepare($koneksi, "INSERT INTO Siswa (nama, umur) VALUES(?, ?)");
    mysqli_stmt_bind_param($pernyataan, "si", $nama, $umur);
    mysqli_stmt_execute($pernyataan);
}
?>