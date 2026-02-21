<?php
if ($_FILES['document']['error'] == 0) {
    $file = $_FILES['document']['tmp_name'];
    $filename = basename($_FILES['document']['name']);

    $privateKey = openssl_pkey_get_private(file_get_contents("private/server.key"));

    // Hash hesapla
    $hash = hash_file('sha256', $file);

    // İmzala
    $data = file_get_contents($file);
    openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);

    // İmzayı şifrele
    $encryptedSig = openssl_encrypt($signature, "AES-256-CBC", "Sayriks123", 0, "1234567890123456");

    // Log klasörü
    if (!is_dir("logs")) mkdir("logs");
    file_put_contents("logs/$filename.sig.enc", $encryptedSig);

    $log = "Dosya: $filename\nTarih: " . date("Y-m-d H:i:s") . "\nCihaz: " . gethostname() . "\nHash: $hash\n";
    file_put_contents("logs/$filename.log", $log);

    echo "<h2>İmzalama Başarılı ✔</h2><p>Log ve imza dosyaları kaydedildi.</p>";
} else {
    echo "Dosya yüklenemedi!";
}
?>