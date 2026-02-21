<?php
session_start();
$users = json_decode(file_get_contents("admin/users.json"), true);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username]) && password_verify($password, $users[$username]['password'])) {
        $_SESSION['user'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Hatalı giriş!";
    }
}
?>
<form method="post">
  <h2>Giriş Yap</h2>
  <input type="text" name="username" placeholder="Kullanıcı Adı" required><br>
  <input type="password" name="password" placeholder="Şifre" required><br>
  <button type="submit">Giriş</button>
</form>
<?php if(isset($error)) echo "<p>$error</p>"; ?>