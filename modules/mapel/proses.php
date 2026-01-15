<?php
include '../../config/koneksi.php';

if(isset($_POST['simpan'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kat  = $_POST['kategori'];

    mysqli_query($koneksi, "INSERT INTO mapel (kode_mapel, nama_mapel, kategori) VALUES ('$kode', '$nama', '$kat')");
    header("Location: ../../main.php?page=mapel");

} elseif(isset($_POST['update'])) {
    $id   = $_POST['id'];
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kat  = $_POST['kategori'];

    mysqli_query($koneksi, "UPDATE mapel SET kode_mapel='$kode', nama_mapel='$nama', kategori='$kat' WHERE id='$id'");
    header("Location: ../../main.php?page=mapel");

} elseif($_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM mapel WHERE id='$id'");
    header("Location: ../../main.php?page=mapel");
}
?>