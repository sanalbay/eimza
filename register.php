<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $users = json_decode(file_get_contents("admin/users.json"), true);
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $users[$username] = ["password" => $password, "role" => "user"];
    file_put_contents("admin/users.json", json_encode($users, JSON_PRETTY_PRINT));
    echo "Kayıt başarılı! <a href='login.php'>Giriş yap</a>";
}
?>
<form method="post">
  <h2>Kayıt Ol</h2>
  <input type="text" name="username" placeholder="Kullanıcı Adı" required><br>
  <input type="password" name="password" placeholder="Şifre" required><br>
  <button type="submit">Kayıt Ol</button>
</form>