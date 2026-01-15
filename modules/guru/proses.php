<?php
include '../../config/koneksi.php';

// Fungsi Upload
function uploadFoto() {
    $namaFile = $_FILES['foto']['name'];
    $tmpName = $_FILES['foto']['tmp_name'];
    $namaBaru = uniqid() . '-' . $namaFile;
    move_uploaded_file($tmpName, '../../uploads/guru/' . $namaBaru);
    return $namaBaru;
}

if(isset($_POST['simpan'])) {
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Password di-enkripsi
    $role = $_POST['role'];
    $status = $_POST['status'];
    $foto = 'default_guru.jpg';

    if(!empty($_FILES['foto']['name'])) { $foto = uploadFoto(); }

    mysqli_query($koneksi, "INSERT INTO guru (nip, nama_lengkap, password, role, status_aktif, foto) VALUES ('$nip', '$nama', '$pass', '$role', '$status', '$foto')");
    header("Location: ../../main.php?page=guru");

} elseif(isset($_POST['update'])) {
    $id = $_POST['id'];
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $role = $_POST['role'];
    $status = $_POST['status'];
    
    // Logic update password
    $pass_query = "";
    if(!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $pass_query = ", password='$pass'";
    }

    // Logic update foto
    $foto_query = "";
    if(!empty($_FILES['foto']['name'])) {
        $foto = uploadFoto();
        $foto_query = ", foto='$foto'";
    }

    $query = "UPDATE guru SET nip='$nip', nama_lengkap='$nama', role='$role', status_aktif='$status' $pass_query $foto_query WHERE id='$id'";
    mysqli_query($koneksi, $query);
    header("Location: ../../main.php?page=guru");

} elseif($_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM guru WHERE id='$id'");
    header("Location: ../../main.php?page=guru");
}
?>