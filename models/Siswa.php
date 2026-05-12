<?php
require_once "config/koneksi.php";

function ambilsemuaSiswa(){
    global $koneksi;

    $hasil = mysqli_query($koneksi, "SELECT * FROM Siswa");
    return $hasil;
}
function buatSiswa($nama, $umur){
    global $koneksi;

    $pernyataan = $koneksi->prepare("INSERT INTO Siswa (nama, umur) VALUES(?, ?)");
    $pernyataan->bind_param("si", $nama, $umur);
    $pernyataan->execute();
    $pernyataan->close();
}
function hapusSiswa($id) {
    global $koneksi;

    $pernyataan = $koneksi->prepare("DELETE FROM Siswa WHERE id = ?");
    $pernyataan->bind_param("i", $id);
    $pernyataan->execute();
    $pernyataan->close();
}
?>