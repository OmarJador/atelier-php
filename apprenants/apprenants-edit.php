<?php 
function fillUpdate($conn){
$id = (int) $_GET["id"];
$sql = "SELECT * FROM apprenants WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->execute(["id"=>$id]);
$apprenant = $stmt->fetch();
$nom = $apprenant["nom"];
$prenom = $apprenant["prenom"];
$photo = $apprenant["photo"];
$path = "./../images/" . "$photo";
$values = array("nom"=>$nom,"prenom" => $prenom,"path"=>$path);
return $values;
}
?>