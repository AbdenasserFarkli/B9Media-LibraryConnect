<?php

session_start();


if (!isset($_SESSION['ID-user'])) {
  header("Location: login.php");
  exit;
}
require_once __DIR__ . '/../config/db.php';
$id = $_GET['ouvrage_id'];
$quarygetdata = "SELECT  Ouvrages.OuvrageID,auteur,Titre,annee,Isbn,nombre_dexemplaires, Categories.categoreID,libelle
 from Ouvrages inner join  Ouvrage_Categorie  on  Ouvrage_Categorie.OuvrageID =Ouvrages.OuvrageID inner join
 Categories on Ouvrage_Categorie.categoreID =Categories.categoreID where Ouvrages.OuvrageID = :id";
$stm = $pdo->prepare($quarygetdata);
$stm->execute(["id"=>$id]);
$rusult = $stm->fetch(PDO::FETCH_ASSOC);



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  

}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier un ouvrage - Médiathèque</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <header class="entete">
    <div class="entete__contenu">
      <p class="entete__titre">Médiathèque</p>
      <nav class="navigation">
        <a href="catalogue.php" class="actif">Catalogue</a>
        <a href="prets.php">Prêts</a>
        <a href="login.php">Déconnexion</a>
      </nav>
    </div>
  </header>

  <main class="conteneur">
    <h1 class="titre-page">Modifier un ouvrage</h1>

    <div class="carte">

      <form class="formulaire" method="post" action="modifier-livre.html">

        <!-- PHP : champ caché pour renvoyer l'id au traitement -->
        <input type="hidden" name="ouvrage_id" value="<?=   $id ?>">

        <div class="champ">
          <label for="titre">Titre *</label>
          <input type="text" id="titre" name="titre" maxlength="100" value="<?=$rusult['Titre'] ?>" required>
        </div>

        <div class="champ">
          <label for="auteur">Auteur *</label>
          <input type="text" id="auteur" name="auteur" maxlength="50" value="<?=$rusult['auteur'] ?>" required>
        </div>

        <div class="champ">
          <label for="annee">Date de parution *</label>
          <input type="date" id="annee" name="annee" value="<?= $rusult['annee'] ?>" required>
        </div>

        <div class="champ">
          <label for="isbn">ISBN *</label>
          <input type="text" id="isbn" name="isbn" maxlength="255" value="<?=$rusult['Isbn'] ?>" required>
        </div>

        <div class="champ">
          <label for="nombre_dexemplaires">Nombre d'exemplaires *</label>
          <input type="number" id="nombre_dexemplaires" name="nombre_dexemplaires" min="0" value="<?= $rusult['nombre_dexemplaires'] ?>" required>
        </div>

        <fieldset class="champ">
          <legend>Catégories * (une ou plusieurs)</legend>
          <div class="liste-cases">

           <?php
$categories = [
    1 => 'Informatique',
    2 => 'Roman',
    3 => 'Science',
    4 => 'Développement personnel',
    5 => 'Histoire et stratégie'
];

$categories_ouvrage = array_column($rusult, 'categoreID');

foreach ($categories as $id_categorie => $nom_categorie) {
?>

    <label>
        <input type="checkbox"
            name="categories[]"
            value="<?= $id_categorie ?>"
            <?= in_array($id_categorie, $categories_ouvrage) ? 'checked' : '' ?>>
        <?= $nom_categorie ?>
    </label>

<?php } ?>
          </div>
        </fieldset>

        <div class="formulaire__actions">
          <button type="submit" class="bouton">Mettre à jour</button>
          <a href="catalogue.html" class="bouton bouton--secondaire">Annuler</a>
        </div>
      </form>
    </div>
  </main>

  <footer class="pied-de-page">Médiathèque - application interne</footer>

</body>

</html>