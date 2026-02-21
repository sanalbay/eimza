<?php
session_start();
if ($_SESSION['role'] != 'admin') { die("Yetkisiz erişim!"); }

echo "<h2>Admin Ayarları</h2>";
echo "<p>Buradan şifreleme anahtarlarını, klasör yapısını ve algoritmaları belirleyebilirsiniz.</p>";
?>