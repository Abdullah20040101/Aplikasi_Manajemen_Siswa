<?php
include '../../config/koneksi.php';

// Fungsi Upload Foto
function uploadFoto() {
    $namaFile = $_FILES['foto']['name'];
    $tmpName = $_FILES['foto']['tmp_name'];
    
    // Rename file agar unik
    $ekstensi = explode('.', $namaFile);
    $ekstensi = strtolower(end($ekstensi));
    $namaBaru = uniqid() . '.' . $ekstensi;

    move_uploaded_file($tmpName, '../../uploads/siswa/' . $namaBaru);
    return $namaBaru;
}

if(isset($_POST['simpan'])) {
    $nis  = $_POST['nis'];
    $nama = $_POST['nama'];
    $kls  = $_POST['id_kelas'];
    $foto = 'default_siswa.jpg';

    if($_FILES['foto']['error'] === 0) {
        $foto = uploadFoto();
    }

    mysqli_query($koneksi, "INSERT INTO siswa (nis, nama_lengkap, id_kelas, foto) VALUES ('$nis', '$nama', '$kls', '$foto')");
    header("Location: ../../main.php?page=siswa");

} elseif(isset($_POST['update'])) {
    $id   = $_POST['id'];
    $nis  = $_POST['nis'];
    $nama = $_POST['nama'];
    $kls  = $_POST['id_kelas'];
    $foto = $_POST['foto_lama'];

    if($_FILES['foto']['error'] === 0) {
        $foto = uploadFoto(); // Ganti foto baru
    }

    mysqli_query($koneksi, "UPDATE siswa SET nis='$nis', nama_lengkap='$nama', id_kelas='$kls', foto='$foto' WHERE id='$id'");
    header("Location: ../../main.php?page=siswa");

} elseif($_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    // Hapus fisik foto jika bukan default (opsional)
    mysqli_query($koneksi, "DELETE FROM siswa WHERE id='$id'");
    header("Location: ../../main.php?page=siswa");
}
?>