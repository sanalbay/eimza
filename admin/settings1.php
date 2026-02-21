<?php
session_start();
if ($_SESSION['role'] != 'admin') { die("Yetkisiz erişim!"); }

echo "<h2>Admin Paneli</h2>";
echo "<p>Buradan şifreleme anahtarlarını, algoritmaları ve kullanıcıları yönetebilirsiniz.</p>";
?>