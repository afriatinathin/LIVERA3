<?php
session_start();

// koneksi database
require_once __DIR__ . '/koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = strtolower(trim($_POST['username']));
  $password = $_POST['password'];
  $role     = strtolower($_POST['role']);

  if ($username === "" || $password === "" || $role === "") {
    $error = "Semua data wajib diisi.";
  } else {
    // cek sudah terdaftar (cari di kolom email atau nama)
    $cek = mysqli_prepare($conn, "SELECT id_user FROM users WHERE LOWER(email)=? OR LOWER(nama)=? LIMIT 1");
    mysqli_stmt_bind_param($cek, "ss", $username, $username);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
      $error = "Username sudah terdaftar.";
    } else {
      // simpan ke tabel users.
      // Catatan: form tidak punya input email terpisah, jadi kita simpan username ke kolom email.
      $nama = $username;
      $email = $username;

      // coba insert dengan kolom role (kalau ada)
      $sqlRole = "INSERT INTO users (nama, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
      $ins = mysqli_prepare($conn, $sqlRole);
      if ($ins) {
        mysqli_stmt_bind_param($ins, "ssss", $nama, $email, $password, $role);
        $ok = mysqli_stmt_execute($ins);
      } else {
        // fallback kalau kolom role belum ada
        $sql = "INSERT INTO users (nama, email, password, created_at) VALUES (?, ?, ?, NOW())";
        $ins2 = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($ins2, "sss", $nama, $email, $password);
        $ok = mysqli_stmt_execute($ins2);
      }

      if ($ok) {
        header("Location: index.php");
        exit;
      } else {
        $error = "Gagal mendaftar. Coba lagi.";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Akun | LIVERA</title>
<style>
body{
  font-family:'Segoe UI',sans-serif;
  background:#f7f3ee;
}
.box{
  width:360px;
  margin:80px auto;
  background:#f3ede4;
  padding:30px;
  border-radius:14px;
}
input,select,button{
  width:100%;
  padding:10px;
  margin:8px 0;
}
button{
  background:#c27a3a;
  color:#fff;
  border:none;
}
</style>
</head>
<body>

<div class="box">
<h3>Daftar Akun</h3>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role" required>
  <option value="">Pilih Role</option>
  <option value="pelanggan">Pelanggan</option>
  <option value="owner">Owner</option>
  <option value="kurir">Kurir</option>
</select>

<button type="submit">Daftar</button>

<?php if($error): ?>
<p style="color:red"><?= $error ?></p>
<?php endif; ?>

</form>

<p style="text-align:center">
<a href="index.php">← Kembali ke Login</a>
</p>
</div>

</body>
</html>
