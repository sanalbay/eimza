# E‑Sayriks Dijital İmza Portalı

## 🚀 Kurulum
1. WampServer `www` klasörüne `e-sayriks` dizinini kopyalayın.
2. `certs/server.crt` ve `private/server.key` dosyalarını oluşturun.
3. `admin/users.json` içine kullanıcıları tanımlayın.

## 🔑 Kullanıcı Sistemi
- Kullanıcılar `register.php` üzerinden kayıt olur.
- `login.php` ile giriş yapar.
- Her kullanıcıya özel klasör `logs/username/` altında tutulur.

## 🖊️ İmzalama
- Dosya yüklenir → özel anahtar ile imzalanır.
- İmza AES‑256 ile şifrelenir.
- Log dosyası oluşturulur (tarih, cihaz, hash).

## ✔ Doğrulama
- Dosya yüklenir → imza çözülür.
-