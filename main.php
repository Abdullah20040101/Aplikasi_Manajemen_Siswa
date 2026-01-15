<?php
session_start(); // Mulai sesi
include 'config/koneksi.php';

// Cek apakah sudah login?
if($_SESSION['status'] != "login") {
    header("Location: index.php?pesan=belum_login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Informasi Sekolah</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <?php include 'layout/header.php'; ?>

  <?php include 'layout/sidebar.php'; ?>

  <div class="content-wrapper">
    <?php
    if (isset($_GET['page'])) {
        $page = $_GET['page'];

        switch ($page) {
            case 'dashboard':
                include 'modules/dashboard/index.php';
                break;
            
            // --- MODUL SISWA ---
            case 'siswa':
                include 'modules/siswa/index.php';
                break;
            case 'tambah-siswa':
                include 'modules/siswa/form.php';
                break;
            case 'edit-siswa':
                include 'modules/siswa/form.php';
                break;

            // --- MODUL KELAS ---
            case 'kelas':
                include 'modules/kelas/index.php';
                break;
            case 'tambah-kelas':
                include 'modules/kelas/form.php';
                break;
            case 'edit-kelas':
                include 'modules/kelas/form.php';
                break;
            
            // --- MODUL GURU (Sama polanya, buat nanti) ---
            // ... (Kode sebelumnya: Dashboard, Siswa, Kelas) ...

            // --- MODUL GURU ---
            case 'guru':
                include 'modules/guru/index.php';
                break;
            case 'tambah-guru':
                include 'modules/guru/form.php';
                break;
            case 'edit-guru':
                include 'modules/guru/form.php';
                break;

            // --- MODUL MAPEL ---
            case 'mapel':
                include 'modules/mapel/index.php';
                break;
            case 'tambah-mapel':
                include 'modules/mapel/form.php';
                break;
            case 'edit-mapel':
                include 'modules/mapel/form.php';
                break;
            
            // ... (Kode sebelumnya) ...

            // --- MODUL JAM PELAJARAN ---
            case 'jam':
                include 'modules/jam/index.php';
                break;
            case 'tambah-jam':
                include 'modules/jam/form.php';
                break;

            // --- MODUL JADWAL ---
            case 'jadwal':
                include 'modules/jadwal/index.php';
                break;
            case 'tambah-jadwal':
                include 'modules/jadwal/form.php';
                break;
            // --- MODUL POIN ---
            case 'poin-kategori':
                include 'modules/poin/kategori.php';
                break;
            case 'poin-input':
                include 'modules/poin/input.php';
                break;
            case 'poin-riwayat':
                include 'modules/poin/riwayat.php';
                break;

           // --- MODUL LAPORAN (SUDAH DIPISAH) ---
            
            case 'laporan-absensi':
                // Panggil file khusus absensi
                include 'modules/laporan/view_absensi.php'; 
                break;
                
            case 'laporan-poin':
                // Panggil file khusus poin
                include 'modules/laporan/view_poin.php'; 
                break;
            // --- MODUL ABSENSI ---
            case 'absensi':
                include 'modules/absensi/index.php';
                break;
            // ... (Case default dll) ...

            // ... (kode case lain di atasnya) ...

            // --- AREA KHUSUS SISWA (TAMBAHKAN INI) ---
            case 'siswa-jadwal':
                include 'modules/siswa_area/jadwal.php';
                break;
                
            case 'siswa-poin':
                include 'modules/siswa_area/poin.php';
                break;

            // ... (baris default: include 'home.php' ada di bawah sini) ...

            default:
                echo "<center><h3>Halaman tidak ditemukan!</h3></center>";
                break;
        }
    } else {
        include 'modules/dashboard/index.php';
    }
    ?>
  </div>
  <?php include 'layout/footer.php'; ?>