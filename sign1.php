<?php
session_start();
$user = $_SESSION['user'];
$dir = "logs/$user";
if (!is_dir($dir)) mkdir($dir, 0777, true);

$file = $_FILES['document']['tmp_name'];
$filename = basename($_FILES['document']['name']);
$data = file_get_contents($file);

$privateKey = openssl_pkey_get_private(file_get_contents("private/server.key"));
$hash = hash_file('sha256', $file);

openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
$encryptedSig = openssl_encrypt($signature, "AES-256-CBC", "Sayriks123", 0, "1234567890123456");

file_put_contents("$dir/$filename.sig.enc", $encryptedSig);
file_put_contents("$dir/$filename.log", "Dosya: $filename\nTarih: ".date("Y-m-d H:i:s")."\nCihaz: ".gethostname()."\nHash: $hash\n");

echo "İmzalama başarılı ✔";
?>