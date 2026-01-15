<?php
include 'config/koneksi.php';

// Password yang diinginkan
$password_baru = '123456';
// Enkripsi password sesuai standar server ini
$password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

// Update SEMUA siswa agar passwordnya 123456
$query = "UPDATE siswa SET password = '$password_hash'";

if(mysqli_query($koneksi, $query)) {
    echo "<h1>SUKSES!</h1>";
    echo "<h3>Password semua siswa berhasil di-reset menjadi: <b>123456</b></h3>";
    echo "<p>Silakan coba login kembali menggunakan NIS.</p>";
    echo "<a href='index.php'>Kembali ke Halaman Login</a>";
} else {
    echo "Gagal Reset: " . mysqli_error($koneksi);
}
?>