<?php

function serche($pdo,$title){
    $quaryserche="SELECT Ouvrages.OuvrageID, auteur,Titre,annee,Isbn,nombre_dexemplaires,libelle from Ouvrages inner join Ouvrage_Categorie on
 Ouvrage_Categorie.OuvrageID=Ouvrages.OuvrageID 
 inner join Categories on Ouvrage_Categorie.categoreID=Categories.categoreID where Titre = :title or  auteur = :title  ORDER BY Ouvrage_Categorie.OuvrageID desc";
 $toprepare=$pdo->prepare($quaryserche);
 $toprepare->execute(["title"=>$title]);
 $data=$toprepare->fetchAll(PDO::FETCH_ASSOC);
 return $data ;

}
?>