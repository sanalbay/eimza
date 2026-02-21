<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $users = json_decode(file_get_contents("users.json"), true);
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username]) && password_verify($password, $users[$username]['password'])) {
        $_SESSION['user'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Hatalı giriş!";
    }
}
?>
<form method="post">
  Kullanıcı Adı: <input type="text" name="username"><br>
  Şifre: <input type="password" name="password"><br>
  <button type="submit">Giriş Yap</button>
</form>