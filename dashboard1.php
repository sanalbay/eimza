<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

echo "<h1>Hoşgeldin ".$_SESSION['user']."</h1>";
echo "<a href='logout.php'>Çıkış Yap</a><br>";

if ($_SESSION['role'] == 'admin') {
    echo "<a href='admin/settings.php'>Admin Paneli</a><br>";
}

echo "<h2>Dosya İşlemleri</h2>";
?>
<form action="sign.php" method="post" enctype="multipart/form-data">
  <input type="file" name="document" required>
  <button type="submit">İmzala</button>
</form>

<form action="verify.php" method="post" enctype="multipart/form-data">
  <input type="file" name="document" required>
  <button type="submit">Doğrula</button>
</form>