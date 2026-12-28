<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
 
  $stmt = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
  $equipements = $stmt->fetchAll();
  
  $equipementSelectionne = (int) ($_GET['equipement'] ?? 0);
  $erreurs = [];
  $emprunteur = '';
  $email = '';
  $dateSortie = '';
  $dateRetour = '';
  $remarques = '';
  
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $emprunteur = trim($_POST['emprunteur'] ?? '');
  $email      = trim($_POST['email'] ?? '');
  $equipement = (int) ($_POST['equipement'] ?? 0);
  
  $equipementSelectionne = $equipement;

  $dateSortie = trim($_POST['date_sortie'] ?? '');
  $dateRetour = trim($_POST['date_retour'] ?? '');
  $remarques  = trim($_POST['remarques'] ?? '');

  if ($emprunteur === '') {
      $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $erreurs[] = "L'adresse e-mail n'est pas valide.";
  }
  if ($dateSortie === '' || $dateRetour === '') {
      $erreurs[] = "Les deux dates sont obligatoires.";
  } elseif ($dateRetour < $dateSortie) {
      $erreurs[] = "La date de retour prévue ne peut pas être antérieure à la date de sortie.";
  }

  
  $idsDisponibles = array_map(static fn(array $eq): int => (int) $eq['id'], $equipements);
  if (!in_array($equipement, $idsDisponibles, true)) {
      $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
  }

  if (empty($erreurs)) {
    try {
        
        $pdo->beginTransaction();

        
        $sqlInsert = "INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
        VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':equipement_id'      => $equipement,
            ':emprunteur'         => $emprunteur,
            ':email'              => $email,
            ':date_sortie'        => $dateSortie,
            ':date_retour_prevue' => $dateRetour,
            ':remarques'          => $remarques !== '' ? $remarques : null,
        ]);
                

        
        $sqlUpdate = "UPDATE equipements
                      SET etat = 'Prêté'
                      WHERE id = :id AND etat = 'Disponible'";

        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute([':id' => $equipement]);

        if ($stmtUpdate->rowCount() !== 1) {
            throw new RuntimeException("L'équipement n'est plus disponible.");
        }

        
        $pdo->commit();

      
        header('Location: detail.php?id=' . $equipement);

        exit;

    } catch (Throwable $e) {
       
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erreurs[] = "Impossible d'enregistrer le prêt pour le moment.";
    }
}


}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Nouveau prêt | Prêt de matériel</title>
</head>

<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal" aria-controls="navPrincipal" aria-expanded="false" aria-label="Basculer la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPrincipal">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2 class="mb-3">Nouveau prêt</h2>
    <!-- 5 message d'erreur -->
      <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger" role="alert">
          <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
              <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

    <form action="formulaire.php" method="post" class="row g-3">

      <div class="col-12">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($emprunteur) ?>">
      </div>

      <div class="col-12">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>">
      </div>

      <div class="col-12">
        <label for="equipement" class="form-label">Équipement</label>
        
        <select id="equipement" name="equipement" class="form-select">
          <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $equipementSelectionne ? 'selected' : '' ?>>
              <?= e($eq['reference']) ?> — <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>

      </div>

      <div class="col-md-6">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($dateSortie) ?>">
      </div>

      <div class="col-md-6">
        <label for="date_retour" class="form-label">Retour prévu</label>
        <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= e($dateRetour) ?>">
      </div>

      <div class="col-12">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= e($remarques) ?></textarea>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
      </div>
    </form>
  </main>

  <footer class="border-top py-3 mt-5 text-center text-body-secondary">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
