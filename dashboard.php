<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

echo "<h1>Hoşgeldin ".$_SESSION['user']."</h1>";

if ($_SESSION['role'] == 'admin') {
    echo "<a href='admin/settings.php'>Admin Paneli</a>";
}

// Kullanıcıya özel dosyaları listele
$userDir = "users/".$_SESSION['user']."/logs/";
foreach (glob($userDir."*.log") as $file) {
    echo "<p><a href='$file'>".basename($file)."</a></p>";
}
?>