<?php


require_once __DIR__ . '/../config/db.php';
session_start();
if (isset($_SESSION['ID-user'])) {
  header("Location: catalogue.php");
}
$error = false;
$errormail = false;
$errorpass = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  if (empty($_POST['email'])) {
    $errormail = true;
    exit;
  }
  if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errormail = true;
  }

  $password = $_POST['mot_de_passe'];
  if (empty($_POST['mot_de_passe'])) {
    $errorpass = true;
  }
  $quarysql = "SELECT * FROM users WHERE email = :email";
  $torequte = $pdo->prepare($quarysql);
  $torequte->execute(['email' => trim($email)]);
  $user = $torequte->fetch();
  if ($user && password_verify($password, $user['Pass'])) {
    $_SESSION['ID-user'] = $user['id'];
    header("Location: catalogue.php");
    exit;
  } else {
    $error = true;
  }
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion - Médiathèque</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="page-connexion">

  <main class="carte carte-connexion">
    <h1>Médiathèque</h1>
    <p class="champ__aide" style="text-align:center">Espace réservé aux bibliothécaires</p>

    <!-- PHP (US-01) : afficher ce message seulement si les identifiants sont invalides -->
    <div class="message message--erreur" <?= $error ? '' : 'hidden' ?>>
      Identifiant ou mot de passe incorrect.
    </div>

    <!-- PHP (US-01) : method="post", traité en haut de la page avec password_verify() -->
    <form class="formulaire" method="post" action="login.php">
      <div class="champ">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <p class="message message--erreur" <?= $errormail ? '' : 'hidden' ?>>
          "Le email Unvalid .
        </p>
      </div>

      <div class="champ">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        <p class="message message--erreur" <?= $errorpass ? '' : 'hidden' ?>>
          "Le mot de passe est obligatoire.
        </p>
      </div>

      <button type="submit" class="bouton">Se connecter</button>

    </form>
  </main>

</body>

</html>