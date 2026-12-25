<?php session_start();
if (!isset($_SESSION['ID-user'])) {
  header("Location: login.php");
  exit;
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/searche.php';
$quaryselctordta = "SELECT Ouvrages.OuvrageID,auteur,Titre,annee,Isbn,nombre_dexemplaires,libelle from Ouvrages inner join Ouvrage_Categorie on
 Ouvrage_Categorie.OuvrageID=Ouvrages.OuvrageID 
 inner join Categories on Ouvrage_Categorie.categoreID=Categories.categoreID ORDER BY Ouvrage_Categorie.OuvrageID desc  ";
$selectdata = $pdo->prepare($quaryselctordta);
$selectdata->execute();
$rusult = $selectdata->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  if (isset($_GET['q'])) {
    $recherche = trim($_GET['q']);
    $rusult = serche($pdo, $recherche);
  }
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catalogue - Médiathèque</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <!-- PHP : tout ce bloc "entete" ira dans includes/header.php, puis require sur chaque page -->
  <!-- PHP (US-06) : require_login() tout en haut de la page -->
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
    <h1 class="titre-page">Catalogue des ouvrages</h1>

    <!-- PHP (US-03/04) : message flash en session, affiché une seule fois puis supprimé -->
    <div class="message message--succes">
      L'ouvrage a bien été ajouté.
    </div>

    <div class="carte barre-actions">
      <!-- PHP (US-02) : method="get", lire $_GET['q'], requête LIKE sur Titre et auteur -->
      <form class="formulaire-recherche" method="get" action="catalogue.php">
        <input type="text" name="q" placeholder="Rechercher par titre ou auteur">
        <button type="submit" class="bouton">Rechercher</button>
        <a href="catalogue.php" class="bouton bouton--secondaire">Réinitialiser</a>
      </form>

      <a href="ajouter-livre.php" class="bouton">+ Ajouter un ouvrage</a>
    </div>

    <!-- PHP (US-02) : si aucun résultat, afficher ce message à la place du tableau -->
    <div class="message message--info">
      Aucun ouvrage ne correspond à votre recherche.
    </div>

    <div class="carte tableau-conteneur">
      <table class="tableau">
        <thead>
          <tr>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Année</th>
            <th>ISBN</th>
            <th>Catégories</th>
            <th>Exemplaires</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rusult as $ovrage) { ?>
            <tr>
              <td><?php echo $ovrage['Titre'] ?></td>
              <td><?php echo $ovrage['auteur'] ?></td>
              <td><?php echo $ovrage['annee'] ?></td>
              <td><?php echo $ovrage['Isbn'] ?></td>
              <td><?php echo $ovrage['libelle'] ?></td>
              <td><?php echo $ovrage['nombre_dexemplaires'] ?></td>
              <td class="tableau__actions">
                <!-- PHP : l'id de l'ouvrage va dans l'URL : modifier-livre.php?id=... -->
                <a href="modifier-livre.php?ouvrage_id=<?= $ovrage['OuvrageID'] ?>" class="bouton bouton--petit bouton--secondaire">Modifier</a>
                <a href="supprimer-livre.php?ouvrage_id=<?= $ovrage['OuvrageID'] ?>"
   class="bouton bouton--petit bouton--danger">
   Supprimer
</a>
              </td>
            </tr>
          <?php } ?>

        </tbody>
      </table>
    </div>
  </main>

  <footer class="pied-de-page">Médiathèque - application interne</footer>

</body>

</html>