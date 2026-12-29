<?php ;
// require "./../config/database.php";

function afficherApprenants($conn){;
$sql = "SELECT * FROM apprenants";
$stmt = $conn->prepare($sql);
$stmt->execute();
$apprenants = $stmt->fetchAll();

foreach($apprenants as $apprenant){

$id = $apprenant["id"];
$nom = $apprenant["nom"];
$prenom = $apprenant["prenom"];
$photo = $apprenant["photo"];


echo <<<HTML

        <tr>
          <td>
            <img src="./../images/$photo" alt="Photo de Sara Alaoui"
                 width="48" height="48" class="rounded-circle object-fit-cover">
          </td>
          <td>$nom</td>
          <td>$prenom</td>
          <td class="d-flex gap-3">
            <a type="button" class="btn-solid theme-primary" href="apprenants-modification.php?id=$id">modifier</a>
            <form action="" method="post" >
              <input type="hidden" value="$id" name="apprenant" >
              <button type="submit" name="supprimer" class="btn-solid theme-danger">supprimer</button>
            </form>
          </td>
        </tr>


 HTML;


}


};

// afficherApprenants($conn);

 ?>