<?php
session_start();
// Pastikan path ke koneksi.php benar (naik 2 folder)
include '../../config/koneksi.php';

// Cek koneksi database
if (!$koneksi) {
    die("Koneksi Database Error: " . mysqli_connect_error());
}

// ==========================================================
// 1. LOGIKA SIMPAN KATEGORI (Master Data)
// ==========================================================
if(isset($_POST['simpan_kategori'])) {
    
    $nama  = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $skor  = $_POST['skor'];

    // Validasi Sederhana
    if(empty($nama) || empty($skor)) {
        echo "<script>alert('Data tidak boleh kosong!'); window.history.back();</script>";
        exit;
    }

    $query = "INSERT INTO poin_kategori (nama_poin, jenis, skor) VALUES ('$nama', '$jenis', '$skor')";
    
    // Eksekusi Query
    if(mysqli_query($koneksi, $query)) {
        // Berhasil -> Kembali ke halaman kategori
        header("Location: ../../main.php?page=poin-kategori");
    } else {
        // Gagal -> Tampilkan error
        echo "Gagal Menyimpan Data: " . mysqli_error($koneksi);
    }

// ==========================================================
// 2. LOGIKA HAPUS KATEGORI
// ==========================================================
} elseif(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus_kategori') {
    
    $id = $_GET['id'];
    
    $query = "DELETE FROM poin_kategori WHERE id='$id'";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: ../../main.php?page=poin-kategori");
    } else {
        echo "Gagal Menghapus Data: " . mysqli_error($koneksi);
    }

// ==========================================================
// 3. LOGIKA SIMPAN TRANSAKSI (INPUT PELANGGARAN SISWA)
//    (INI YANG KEMARIN HILANG/KURANG)
// ==========================================================
} elseif(isset($_POST['simpan_transaksi'])) {
    
    // Tangkap data dari form input.php
    $siswa = $_POST['id_siswa'];
    $poin  = $_POST['id_poin'];
    $tgl   = $_POST['tanggal'];
    $ket   = $_POST['keterangan'];
    $petugas = $_SESSION['user_id'] ?? 1; // ID guru yang login

    // Validasi
    if(empty($siswa) || empty($poin)) {
        die("Error: Siswa atau Jenis Pelanggaran belum dipilih.");
    }

    // Query Simpan ke tabel riwayat_poin
    $query = "INSERT INTO riwayat_poin (id_siswa, id_poin, id_petugas, tanggal, keterangan) 
              VALUES ('$siswa', '$poin', '$petugas', '$tgl', '$ket')";
    
    if(mysqli_query($koneksi, $query)) {
        // Jika berhasil, kembali ke halaman Riwayat
        echo "<script>
            alert('Data Pelanggaran Berhasil Disimpan!'); 
            window.location='../../main.php?page=poin-riwayat';
        </script>";
    } else {
        echo "Gagal Simpan Transaksi: " . mysqli_error($koneksi);
    }

// ==========================================================
// JIKA TIDAK ADA TOMBOL YANG DIKLIK
// ==========================================================
} else {
    // Jika file dibuka langsung tanpa tombol simpan
    echo "Dilarang akses langsung ke file ini. Pastikan Anda mengklik tombol Simpan.";
}
?>