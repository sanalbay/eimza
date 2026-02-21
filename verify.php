<?php
if ($_FILES['document']['error'] == 0) {
    $file = $_FILES['document']['tmp_name'];
    $filename = basename($_FILES['document']['name']);

    $cert = file_get_contents("certs/server.crt");
    $publicKey = openssl_pkey_get_public($cert);

    // Şifreli imzayı çöz
    $encryptedSig = file_get_contents("logs/$filename.sig.enc");
    $signature = openssl_decrypt($encryptedSig, "AES-256-CBC", "Sayriks123", 0, "1234567890123456");

    $data = file_get_contents($file);
    $ok = openssl_verify($data, $signature, $publicKey, OPENSSL_ALGO_SHA256);

    if ($ok == 1) {
        echo "<h2>İmza Geçerli ✔</h2>";
    } elseif ($ok == 0) {
        echo "<h2>İmza Geçersiz ✘</h2>";
    } else {
        echo "<h2>Doğrulama Hatası!</h2>";
    }
} else {
    echo "Dosya yüklenemedi!";
}
?>