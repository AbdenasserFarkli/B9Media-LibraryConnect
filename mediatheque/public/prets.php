<?php
session_start();
if (!isset($_SESSION['ID-user'])) {
  header("Location: login.php");
  exit;
}
require_once __DIR__ . '/../config/db.php';

$quary = "SELECT PretsID,Adherents.nom,Ouvrages.Titre,date_sortie,date_retour,date_retour_reelle from Prets inner join Adherents on
Prets.IDAdherent=Adherents.IDAdherent inner join Ouvrages on Prets.OuvrageID=Ouvrages.OuvrageID ORDER BY PretsID desc";

$stm = $pdo->prepare($quary);
$stm->execute();
$data = $stm->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Prêts - Médiathèque</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <!-- PHP : require header.php + require_login() -->
  <header class="entete">
    <div class="entete__contenu">
      <p class="entete__titre">Médiathèque</p>
      <nav class="navigation">
        <a href="catalogue.php">Catalogue</a>
        <a href="prets.php" class="actif">Prêts</a>
        <a href="Logout.php">Déconnexion</a>
      </nav>
    </div>
  </header>

  <main class="conteneur">
    <h1 class="titre-page">Prêts et retours</h1>

    <!-- PHP : message flash (prêt enregistré, retour enregistré) -->
    <div class="message message--succes">
      Le retour a bien été enregistré.
    </div>

    <div class="barre-actions">
      <span></span>
      <a href="ajouter-pret.php" class="bouton">+ Nouveau prêt</a>
    </div>

    <div class="carte tableau-conteneur">
      <table class="tableau">
        <thead>
          <tr>
            <th>Adhérent</th>
            <th>Ouvrage</th>
            <th>Date de sortie</th>
            <th>Retour prévu</th>
            <th>Retour réel</th>
          </tr>
        </thead>
        <tbody>

          <?php foreach ($data as $prete) { ?>
            <tr>
              <td><?php echo $prete['nom'] ?></td>
              <td><?php echo $prete['Titre'] ?></td>
              <td><?php echo $prete['date_sortie'] ?></td>
              <td><?php echo $prete['date_retour'] ?></td>
              <td><?php echo $prete['date_retour_reelle'] ?></td>

            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="pied-de-page">Médiathèque - application interne</footer>

</body>

</html>