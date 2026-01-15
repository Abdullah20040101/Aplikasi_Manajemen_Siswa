<?php
include '../../config/koneksi.php';

if(isset($_POST['simpan'])) {
    $nama = $_POST['nama_kelas'];
    $kap  = $_POST['kapasitas'];
    $wali = $_POST['wali_kelas_id'] ?: 'NULL';
    
    mysqli_query($koneksi, "INSERT INTO kelas (nama_kelas, kapasitas, wali_kelas_id) VALUES ('$nama', '$kap', $wali)");
    header("Location: ../../main.php?page=kelas");

} elseif(isset($_POST['update'])) {
    $id   = $_POST['id'];
    $nama = $_POST['nama_kelas'];
    $kap  = $_POST['kapasitas'];
    $wali = $_POST['wali_kelas_id'] ?: 'NULL';

    mysqli_query($koneksi, "UPDATE kelas SET nama_kelas='$nama', kapasitas='$kap', wali_kelas_id=$wali WHERE id='$id'");
    header("Location: ../../main.php?page=kelas");

} elseif($_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM kelas WHERE id='$id'");
    header("Location: ../../main.php?page=kelas");
}
?>