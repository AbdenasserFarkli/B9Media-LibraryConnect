<?php
// Page de test : PHP + connexion à la base. À supprimer avant la livraison.
require __DIR__ . '/../config/db.php';

$nb = $pdo->query('SELECT COUNT(*) FROM Ouvrages')->fetchColumn();
echo 'PHP fonctionne. Ouvrages dans la base : ' . (int) $nb;
