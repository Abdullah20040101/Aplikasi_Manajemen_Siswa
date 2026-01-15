<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Sistem Sekolah</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="#"><SISWA>Manajemen SISWA</a>
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Silakan login untuk memulai</p>

      <form action="cek_login.php" method="post">
        <div class="input-group mb-3">
          <input type="number" name="nip" class="form-control" placeholder="NIP / Username" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-id-card"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
          </div>
        </div>
      </form>

      <?php if(isset($_GET['pesan'])): ?>
        <p class="text-danger text-center mt-3">
            <?php 
            if($_GET['pesan'] == 'gagal') echo "Login Gagal! NIP atau Password salah.";
            if($_GET['pesan'] == 'logout') echo "Anda telah logout.";
            if($_GET['pesan'] == 'belum_login') echo "Anda harus login dulu!";
            ?>
        </p>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>