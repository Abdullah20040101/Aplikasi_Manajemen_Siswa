<?php
include '../../config/koneksi.php';

if(isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $mulai = $_POST['mulai'];
    $selesai = $_POST['selesai'];
    
    mysqli_query($koneksi, "INSERT INTO jam_pelajaran (nama_sesi, jam_mulai, jam_selesai) VALUES ('$nama', '$mulai', '$selesai')");
    header("Location: ../../main.php?page=jam");

} elseif($_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM jam_pelajaran WHERE id='$id'");
    header("Location: ../../main.php?page=jam");
}
?>