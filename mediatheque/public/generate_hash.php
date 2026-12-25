<?php
require_once __DIR__ . '/../config/db.php';
$emil="admin@gmail.com";
$password= "admin123";

function genereatehashPassword() {
    global $password;
 $hash=password_hash(  $password,PASSWORD_DEFAULT);

 return $hash;

}
$hashPASS=genereatehashPassword();

$sql = "INSERT INTO users  (email, Pass)
        VALUES (:email, :Pass)";

$stmt = $pdo->prepare($sql);

//  $stmt->execute([
//      "email" =>   $emil,
//      "Pass" => $hashPASS
    
//  ]);
?>