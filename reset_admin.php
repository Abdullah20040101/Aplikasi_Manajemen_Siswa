<?php
include 'config/koneksi.php';

// Kita ubah password NIP 19800101 jadi hash dari "123456"
$password_baru = password_hash("123456", PASSWORD_DEFAULT);

mysqli_query($koneksi, "UPDATE guru SET password='$password_baru' WHERE nip='19800101'");

echo "Password Admin berhasil diperbaiki (di-hash). Silakan coba login lagi.";
?>