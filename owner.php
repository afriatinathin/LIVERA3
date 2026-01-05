<?php
session_start();

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'owner') {
  header('Location: index.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Owner | LIVERA</title>
</head>
<body>
  <h2>Halaman Owner</h2>
  <p>Login sebagai: <b><?php echo htmlspecialchars($_SESSION['user']['username'] ?? ''); ?></b></p>
  <p><a href="logout.php">Logout</a></p>
</body>
</html>
