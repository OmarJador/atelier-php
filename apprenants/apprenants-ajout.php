<?php

function ajouterApprenant($conn){

$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$photo = $_FILES["photo"]["name"];


$sql = "INSERT INTO apprenants(nom,prenom,photo) VALUES (?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->execute(["$nom","$prenom","$photo"]);

$tmp_name = $_FILES["photo"]["tmp_name"];
$path = "./images/" . $photo;

move_uploaded_file($tmp_name,$path);

echo "ajout avec success";


}

if(isset($_POST["ajouter"])){


ajouterApprenant($conn);





}

?>