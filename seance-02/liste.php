<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">

  <title>Équipements | Prêt de matériel</title>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal" aria-controls="navPrincipal" aria-expanded="false" aria-label="Basculer la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPrincipal">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2 class="mb-3">Équipements</h2>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Référence</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4" class="text-center text-body-secondary">Aucun équipement</td>
            </tr>
          <?php else: ?>
            <?php foreach ($equipements as $eq): ?>
              <?php
                $badge = match ($eq['etat']) {
                    'Disponible' => 'text-bg-success',
                    'Prêté'      => 'text-bg-warning',
                    'En panne'   => 'text-bg-danger',
                    default       => 'text-bg-secondary',
                };
              ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge <?= $badge ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>


        
      </table>
    </div>
  </main>

  <footer class="border-top py-3 mt-5 text-center text-body-secondary">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
