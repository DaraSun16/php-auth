<?php
session_start();
require_once 'config.php';

if(isset($_POST['register'])) {
  $username = htmlspecialchars(trim($_POST['username']));
  $email = trim($_POST['email']);
  $password = htmlspecialchars($_POST['password']);
  $confirm = htmlspecialchars($_POST['confirm']);

    /**
   * Vérifier que les mdp sont identique
   */

  if( $password !== $confirm ) {
      $_SESSION['error'] = "les mots de passe ne sont pas identique";
  } else {
    /**
     * Vérifie que le user existe déjà dans la database
     */
    $check = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $check->execute([$username, $email]);

    if( $check->rowCount() > 0 ) {
        $_SESSION['error'] = "Nom de l'utilisateur ou mail déjà pris";
    } else {
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      /**
       * insert dans la bdd
       */
      $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
      $stmt->execute([$username, $email, $hashed]);

      $_SESSION['error'] = "Bravo, vous pouvez vous connecté";
      header('Location: index.php');
      exit;
    }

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
    <form action="register.php" method="post">
      <input type="text" name="username" placeholder="Nom utilisateur">
      <input type="email" name="email" placeholder="Email">
      <input type="password" name="password" placeholder="Mot de passe">
      <input type="password" name="confirm" placeholder="confirmez votre MDP">
      <button type="submit" name="register">Créer un compte</button>
    </form>
    <p>Déjà un compte <a href="index.php">connexion</a></p>
  </div>
</body>
</html>