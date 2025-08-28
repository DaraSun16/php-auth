<?php
session_start();
require_once 'config.php';

if(isset($_POST['login'])) {
  $username = htmlspecialchars(trim($_POST['username']));
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->execute([$username]);
  $user = $stmt->fetch();

  if($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user['username'];
    header("Location: dashboard.php");
    exit;
  } else {
    $_SESSION['error'] = "les identifiants ne sont pas correct";
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div>
    <form action="index.php" method="post">
      <input type="text" name="username" placeholder="Nom d'utilisateur">
      <input type="password" name="password" placeholder="mot de passe">
      <button type="submit" name="login">Se connecter</button>
    </form>
    <p>Pas encore de compte <a href="register.php">Inscription</a></p>
  </div>
</body>
</html>