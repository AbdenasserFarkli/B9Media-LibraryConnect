<?php
session_start();
if (!isset($_SESSION['ID-user'])) {
  header("Location: login.php");
  exit;
}
require_once __DIR__ . '/../config/db.php';

$quaryAd = "SELECT  IDAdherent,nom  from  Adherents";

$stm = $pdo->prepare($quaryAd);
$stm->execute();
$dataAD = $stm->fetchAll(PDO::FETCH_ASSOC);
$quaryOv = "SELECT OuvrageID,Titre  from  Ouvrages";
$stm = $pdo->prepare($quaryOv);
$stm->execute();
$dataOV = $stm->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"]=='POST') {
  $IDAdherent= (int)$_POST['adherent_id'];
  $OuvrageID=(int)$_POST['ouvrage_id'];
  $date_sortie=$_POST['date_sortie'];
$date = new DateTime($date_sortie);
$date->modify('+14 days');

$date_retour = $date->format('Y-m-d');
$quaryAdprete="INSERT into  Prets(IDAdherent,OuvrageID,date_sortie,date_retour)
values(?,?,?,?)";
$stm=$pdo->prepare($quaryAdprete);
$stm->execute([$IDAdherent,$OuvrageID,$date_sortie,$date_retour]);
    header("Location: prets.php");

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt - Médiathèque</title>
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
    <h1 class="titre-page">Enregistrer un prêt</h1>

    <div class="carte">
      <!-- PHP (US-05) : method="post", valider les deux id avec filter_var -->
      <form class="formulaire" method="post" action="ajouter-pret.php">

        <div class="champ">
          <label for="adherent_id">Adhérent *</label>
          <select id="adherent_id" name="adherent_id" required>

            <option value="">-- Choisir un adhérent --</option>
            <?php foreach ($dataAD as $ad) { ?>
              <option value="<?= $ad['IDAdherent'] ?>"><? echo $ad['nom'] ?></option>


            <?php } ?>

            <!-- fin du foreach -->
          </select>
          <p class="champ__aide">Les adhérents suspendus ne peuvent pas emprunter.</p>
        </div>

        <div class="champ">
          <label for="ouvrage_id">Ouvrage *</label>
          <select id="ouvrage_id" name="ouvrage_id" required>
            <option value="">-- Choisir un ouvrage --</option>
            <?php foreach ($dataOV as $ov) { ?>
           <option value="<?= $ov['OuvrageID']?>"><?php echo $ov['Titre'] ?></option>
         <?php  } ?>


          </select>
        </div>

        <div class="champ">
          <label for="date_sortie">Date de sortie</label>
          <!-- PHP : value="<?= date('Y-m-d') ?>" -->
          <input type="date" id="date_sortie" name="date_sortie" value="<?php echo date('Y-m-d')  ?>" required>
        </div>

        <div class="champ">
          <label>Date de retour prévue</label>
          <!-- PHP : calculée côté serveur : date_sortie + 14 jours (strtotime ou DateTime) -->
          <p class="champ__aide">Calculée automatiquement : date de sortie + 14 jours.</p>
        </div>

        <div class="formulaire__actions">
          <button type="submit" class="bouton">Enregistrer le prêt</button>
          <a href="prets.php" class="bouton bouton--secondaire">Annuler</a>
        </div>
      </form>
    </div>
  </main>

  <footer class="pied-de-page">Médiathèque - application interne</footer>

</body>

</html>