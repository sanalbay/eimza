<?php
session_start();
$user = $_SESSION['user'];
$dir = "logs/$user";

$file = $_FILES['document']['tmp_name'];
$filename = basename($_FILES['document']['name']);
$data = file_get_contents($file);

$cert = file_get_contents("certs/server.crt");
$publicKey = openssl_pkey_get_public($cert);

$encryptedSig = file_get_contents("$dir/$filename.sig.enc");
$signature = openssl_decrypt($encryptedSig, "AES-256-CBC", "Sayriks123", 0, "1234567890123456");

$ok = openssl_verify($data, $signature, $publicKey, OPENSSL_ALGO_SHA256);

if ($ok == 1) echo "İmza geçerli ✔";
elseif ($ok == 0) echo "İmza geçersiz ✘";
else echo "Doğrulama hatası!";
?>