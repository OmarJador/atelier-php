<?php
require "./../config/database.php";
require "./apprenants-affichage.php";
require "./apprenants-ajout.php";
require "./apprenants-suppression.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>apprenants</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>


  <!-- In <body> -->
  <div class="container py-5">
    <form action="apprenants.php" method="post" accept="" enctype="multipart/form-data">
      <input type="text" name="nom" placeholder="Nom">
      <input type="text" name="prenom" placeholder="Prenom">
      <input type="file" name="photo">
      <button type="submit" name="ajouter">test</button>
    </form>

    <h1 class="mb-4">Liste des apprenants</h1>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th scope="col">Photo</th>
            <th scope="col">Nom</th>
            <th scope="col">Prénom</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php afficherApprenants($conn) ?>
        </tbody>
      </table>
    </div>
  </div>
</body>

</html>