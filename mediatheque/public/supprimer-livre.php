<?php
session_start();
require_once __DIR__ . '/../config/db.php';



if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $id = $_GET['ouvrage_id'] ?? null;
    $quaryname="SELECT Titre,auteur from Ouvrages where OuvrageID= :id";
    $preq=$pdo->prepare($quaryname);
     $preq->execute(["id"=>$id]);
     $rusult=$preq->fetch(PDO::FETCH_ASSOC);



}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $id = $_POST['ouvrage_id'] ?? null;
      

  $quary="DELETE FROM Ouvrages WHERE OuvrageID = :id";
  $stmt=$pdo->prepare($quary);
 
  $stmt->execute(['id'=>$id]);
    header("Location: catalogue.php");

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Supprimer un ouvrage - Médiathèque</title>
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
    <h1 class="titre-page">Supprimer un ouvrage</h1>

    <div class="carte">
      <!-- PHP (US-04) : charger l'ouvrage avec $_GET['id'] pour afficher son titre -->
      <p>
        Voulez-vous vraiment supprimer l'ouvrage
        <strong><?php echo $rusult['Titre'] ?></strong> <?php  echo $rusult['auteur'] ?>
      </p>
      <p class="champ__aide">Cette action est définitive.</p>

      <!-- PHP : un prêt lié à cet ouvrage bloque la suppression (ON DELETE RESTRICT).
           Attraper PDOException et afficher un message lisible, sans détail technique. -->
      <div class="message message--erreur">
        Impossible de supprimer cet ouvrage : il est lié à des prêts.
      </div>

      <!-- PHP : la suppression se fait en POST, jamais en GET -->
      <form method="post" action="supprimer-livre.php">
        <input type="hidden" name="ouvrage_id" value="<?= $id ?>">
        <div class="formulaire__actions">
          <button type="submit" class="bouton bouton--danger">Oui, supprimer</button>
          <a href="catalogue.php" class="bouton bouton--secondaire">Annuler</a>
        </div>
      </form>
    </div>
  </main>

  <footer class="pied-de-page">Médiathèque - application interne</footer>

</body>
</html>
