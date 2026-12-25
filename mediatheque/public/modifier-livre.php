<?php

session_start();


if (!isset($_SESSION['ID-user'])) {
  header("Location: login.php");
  exit;
}

require_once __DIR__ . '/../config/db.php';
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $id = $_GET['ouvrage_id'];
    $quarygetdata = "SELECT  Ouvrages.OuvrageID,auteur,Titre,annee,Isbn,nombre_dexemplaires, Categories.categoreID,libelle
 from Ouvrages inner join  Ouvrage_Categorie  on  Ouvrage_Categorie.OuvrageID =Ouvrages.OuvrageID inner join
 Categories on Ouvrage_Categorie.categoreID =Categories.categoreID where Ouvrages.OuvrageID = :id";
$stm = $pdo->prepare($quarygetdata);
$stm->execute(["id" => $id]);
$rusult = $stm->fetch(PDO::FETCH_ASSOC);
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id=$_POST['ouvrage_id'];
  $titre = $_POST['titre'];
  $Auteur = $_POST['auteur'];
  $annee = $_POST['annee'];

  $isbn = $_POST['isbn'];
  $nombre_dexemplaires = $_POST['nombre_dexemplaires'];
  $categories= $_POST['categories'];
$queryUPdateOV = "UPDATE Ouvrages  SET Titre = ?, 
 auteur = ?, annee = ?, Isbn = ?, nombre_dexemplaires = ? WHERE OuvrageID = ?";
$quaryUpdate="DELETE from   Ouvrage_Categorie  where OuvrageID = :id";
$insertcate="INSERT into Ouvrage_Categorie(OuvrageID,categoreID) values(?,?)";
$preupdateov=$pdo->prepare($queryUPdateOV);
try {
  $preupdateov->execute([$titre,$Auteur,$annee,$isbn,$nombre_dexemplaires,$id]);

} catch (PDOException $e) {
  exit;
}
$preupdateov=$pdo->prepare($quaryUpdate);
$preupdateov->execute(["id"=>$id]);
$preupdateov=$pdo->prepare($insertcate);

foreach($categories as $cate)
  $preupdateov->execute([$id,$cate]);
header("Location: catalogue.php");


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

      <form class="formulaire" method="post" action="modifier-livre.php">

        <input type="hidden" name="ouvrage_id" value="<?= $id ?>">

        <div class="champ">
          <label for="titre">Titre *</label>
          <input type="text" id="titre" name="titre" maxlength="100" value="<?= $rusult['Titre'] ?>" required>
        </div>

        <div class="champ">
          <label for="auteur">Auteur *</label>
          <input type="text" id="auteur" name="auteur" maxlength="50" value="<?= $rusult['auteur'] ?>" required>
        </div>

        <div class="champ">
          <label for="annee">Date de parution *</label>
          <input type="date" id="annee" name="annee" value="<?= $rusult['annee'] ?>" required>
        </div>

        <div class="champ">
          <label for="isbn">ISBN *</label>
          <input type="text" id="isbn" name="isbn" maxlength="255" value="<?= $rusult['Isbn'] ?>" required>
        </div>

        <div class="champ">
          <label for="nombre_dexemplaires">Nombre d'exemplaires *</label>
          <input type="number" id="nombre_dexemplaires" name="nombre_dexemplaires" min="0" value="<?= $rusult['nombre_dexemplaires'] ?>" required>
        </div>

        <fieldset class="champ">
          <legend>Catégories * (une ou plusieurs)</legend>
          <div class="liste-cases">

            <label><input type="checkbox" name="categories[]" value="1" checked> Informatique</label>
            <label><input type="checkbox" name="categories[]" value="2"> Roman</label>
            <label><input type="checkbox" name="categories[]" value="3"> Science</label>
            <label><input type="checkbox" name="categories[]" value="4"> Développement personnel</label>
            <label><input type="checkbox" name="categories[]" value="5"> Histoire et stratégie</label>
          </div>
        </fieldset>

    </div>
    </fieldset>

    <div class="formulaire__actions">
      <button type="submit" class="bouton">Mettre à jour</button>
      <a href="catalogue.php" class="bouton bouton--secondaire">Annuler</a>
    </div>
    </form>
    </div>
  </main>

  <footer class="pied-de-page">Médiathèque - application interne</footer>

</body>

</html>