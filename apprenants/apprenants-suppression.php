<?php

function supprimerApprenant($conn)
{
    $id = (int) $_POST["apprenant"];

    $sql = "DELETE FROM apprenants WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute(["id" => $id]);

    header("location: apprenants.php");
}

if (isset($_POST["supprimer"])) {
    supprimerApprenant($conn);
}
