<?php

session_start();
$error = false;
$message = "";
$erronumber = false;

require_once __DIR__ . '/../config/db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $Auteur = $_POST['auteur'];
  $title = $_POST['titre'];
  $annee = $_POST['annee'];
  $ISBN = $_POST['isbn'];
  $nombre_dexemplaires = $_POST['nombre_dexemplaires'];
  if (filter_var($nombre_dexemplaires, FILTER_VALIDATE_INT) === false) {
$erronumber=true;
  }
  $categories = $_POST['categories'];
  $sql = "INSERT INTO Ouvrages (auteur, Titre, annee, Isbn, nombre_dexemplaires)

  Value (?,?,?,?,?)";
  $torequte = $pdo->prepare($sql);
  try {
    $torequte->execute([trim($title), trim($Auteur), trim($annee), trim($ISBN), trim($nombre_dexemplaires)]);
  } catch (PDOException $e) {
    $message = "Une erreur est survenue. Veuillez réessayer.";
    $error = true;
    exit;
  }
  if (!$error) {
    $id = $pdo->lastInsertId();
    $SqltablePivo = "INSERT INTO Ouvrage_Categorie (OuvrageID,categoreID)
  value(?,?)";

    foreach ($categories as $cate) {
      $torequte = $pdo->prepare($SqltablePivo);
      $torequte->execute([$id, $cate]);
    }
    header("Location: catalogue.php");
    exit;
  }
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ajouter un ouvrage - Médiathèque</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <!-- PHP : require header.php + require_login() -->
  <header class="entete">
    <div class="entete__contenu">
      <p class="entete__titre">Médiathèque</p>
      <nav class="navigation">
        <a href="catalogue.php" class="actif">Catalogue</a>
        <a href="prets.php">Prêts</a>
        <a href="Logout.php">Déconnexion</a>
      </nav>
    </div>
  </header>

  <main class="conteneur">
    <h1 class="titre-page">Ajouter un ouvrage</h1>

    <div class="carte">
      <!-- PHP (US-03) : method="post", validation côté serveur, tableau $erreurs -->
      <form class="formulaire" method="post" action="ajouter-livre.php">

        <!-- PHP : afficher cette liste seulement si $erreurs n'est pas vide -->
        <div class="message message--erreur" <?= $error ? '' : 'hidden' ?>>
          <?= htmlspecialchars($message) ?>
        </div>

        <div class="champ">
          <label for="titre">Titre *</label>
          <input type="text" id="titre" name="titre" maxlength="100" required>
          <!-- PHP : message d'erreur propre à ce champ -->
          <p class="champ__erreur">Le titre est obligatoire.</p>
        </div>

        <div class="champ">
          <label for="auteur">Auteur *</label>
          <input type="text" id="auteur" name="auteur" maxlength="50" required>
        </div>

        <div class="champ">
          <label for="annee">Date de parution *</label>
          <!-- Colonne "annee" de type DATE dans votre base -->
          <input type="date" id="annee" name="annee" required>
        </div>

        <div class="champ">
          <label for="isbn">ISBN *</label>
          <input type="text" id="isbn" name="isbn" maxlength="255" required>
          <p class="champ__aide">Doit être unique dans la base.</p>
        </div>

        <div class="champ">
          <label for="nombre_dexemplaires">Nombre d'exemplaires *</label>
          <input type="number" id="nombre_dexemplaires" name="nombre_dexemplaires" min="0" value="1" required>
          <p class="message message--erreur" <?= $erronumber ? '' : 'hidden' ?>>
            "Number Invalid . </p>
        </div>

        <fieldset class="champ">
          <legend>Catégories * (une ou plusieurs)</legend>
          <div class="liste-cases">
            <label><input type="checkbox" name="categories[]" value="1"> Informatique</label>
            <label><input type="checkbox" name="categories[]" value="2"> Roman</label>
            <label><input type="checkbox" name="categories[]" value="3"> Science</label>
            <label><input type="checkbox" ncategoriesame="categories[]" value="4"> Développement personnel</label>
            <label><input type="checkbox" name="categories[]" value="5"> Histoire et stratégie</label>
          </div>
        </fieldset>

        <div class="formulaire__actions">
          <button type="submit" class="bouton">Enregistrer</button>
          <a href="catalogue.php" class="bouton bouton--secondaire">Annuler</a>
        </div>
      </form>
    </div>
  </main>

  <footer class="pied-de-page">Médiathèque - application interne</footer>

</body>

</html>