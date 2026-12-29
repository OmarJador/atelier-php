<?php
if (isset($_POST["update"])) {

    $id = (int) $_GET["id"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];

    if (!empty($_FILES["photo"]["name"])) {
        $photo = $_FILES["photo"];
        $path = "./../images/" . $photo["name"];
        move_uploaded_file($photo["tmp_name"], $path);
    }
    

}
