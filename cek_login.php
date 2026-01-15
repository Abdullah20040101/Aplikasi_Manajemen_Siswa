<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['nip']; // Inputan bisa NIP atau NIS
$password = $_POST['password'];

// 1. CEK KE TABEL GURU
$login_guru = mysqli_query($koneksi, "SELECT * FROM guru WHERE nip='$username'");
if(mysqli_num_rows($login_guru) > 0){
    $data = mysqli_fetch_assoc($login_guru);

    if(password_verify($password, $data['password']) || $password == $data['password']){
        $_SESSION['status']   = "login";
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['nama']     = $data['nama_lengkap'];
        $_SESSION['role']     = $data['role']; 
        $_SESSION['foto']     = $data['foto']; // <--- INI TAMBAHANNYA
        
        header("Location: main.php");
        exit;
    }
}

// 2. CEK KE TABEL SISWA
$login_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$username'");
if(mysqli_num_rows($login_siswa) > 0){
    $data = mysqli_fetch_assoc($login_siswa);

    if(password_verify($password, $data['password']) || $password == $data['password']){
        $_SESSION['status']   = "login";
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['nama']     = $data['nama_lengkap'];
        $_SESSION['role']     = 'siswa'; 
        $_SESSION['foto']     = $data['foto']; // <--- INI TAMBAHANNYA
        
        header("Location: main.php");
        exit;
    }
}

header("Location: index.php?pesan=gagal");
?>