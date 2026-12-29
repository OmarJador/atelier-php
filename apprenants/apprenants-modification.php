<?php
require "./../config/database.php";
require "./apprenants-edit.php";
require "./apprenants-update.php";



?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier un apprenant</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <main class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 lg:col-6">
        <h1 class="mb-4">Modifier un apprenant</h1>

        <form action="" method="post" enctype="multipart/form-data" class="card">
          <div class="card-body">

            <div class="mb-4">
              <label for="photo" class="form-label">Photo</label>
              <div class="d-flex align-items-center gap-3">
                <img src="<?php echo fillUpdate($conn)["path"] ?>" alt="Photo actuelle"
                     width="80" height="80" class="rounded-circle object-fit-cover">
                <input type="file" id="photo" name="photo" class="form-control"
                       accept="image/jpeg,image/png,image/webp">
              </div>
              <div class="form-text">Laissez vide pour garder la photo actuelle.</div>
            </div>

            <div class="mb-3">
              <label for="nom" class="form-label">Nom</label>
              <input type="text" id="nom" name="nom" class="form-control" value="<?php echo fillUpdate($conn)["nom"] ?>" required>
            </div>

            <div class="mb-4">
              <label for="prenom" class="form-label">Prénom</label>
              <input type="text" id="prenom" name="prenom" class="form-control" value="<?php echo fillUpdate($conn)["prenom"] ?>" required>
            </div>

            <div class="d-flex justify-content-end gap-2">
              <a href="apprenants.php" class="btn-outline theme-secondary">Annuler</a>
              <button type="submit" class="btn-solid theme-primary" name="update">Enregistrer</button>
            </div>

          </div>
        </form>
      </div>
    </div>
  </main>
</body>
</html>