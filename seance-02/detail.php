<?php
// exigence 1
  require __DIR__ . '/inc/db.php';

  $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
  $equipement = null;
  $prets = [];
  $erreur = null;

  // exigence 3
  if ($id === false || $id === null) {
    http_response_code(404);
    $erreur = "Identifiant d'équipement invalide.";
  } else {
    $pdo = connecter();

    $stmtEq = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = :id');
    $stmtEq->execute([':id' => $id]);
    $equipement = $stmtEq->fetch();

    if (!$equipement) {
        http_response_code(404);
        $erreur = "Équipement introuvable.";
    }
  }
  // exigence 5
  if ($equipement) {
    $stmtPrets = $pdo->prepare(
        'SELECT emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques
         FROM prets
         WHERE equipement_id = :id
         ORDER BY date_sortie DESC, id DESC'
    );
    $stmtPrets->execute([':id' => $id]);
    $prets = $stmtPrets->fetchAll();
  }
  $badgeClass = match ($equipement['etat'] ?? '') {
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
    default      => 'text-bg-secondary',
};



?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= $equipement ? e($equipement['reference']) . ' · ' . e($equipement['designation']) : 'Détail équipement' ?> | Prêt de matériel</title>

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
              <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <div class="mb-3">
      <a href="liste.php" class="link-secondary text-decoration-none">← Retour à la liste</a>
    </div>

    <?php if ($erreur !== null): ?>
      <div class="alert alert-danger" role="alert"><?= e($erreur) ?></div>
    <?php else: ?>
      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 id="eq-titre" class="h4 mb-0">
              <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
            </h2>
            <span id="eq-etat" class="badge <?= e($badgeClass) ?>"><?= e($equipement['etat']) ?></span>
          </div>

          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a id="eq-emprunter"
               href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
               class="btn btn-primary">
              Emprunter
            </a>
          <?php endif; ?>
        </div>
      </div>

      <section aria-labelledby="titre-historique">
        <h3 id="titre-historique" class="h5 mb-3">Historique des prêts</h3>
        <?php if (empty($prets)): ?>
          <p class="text-body-secondary">Aucun prêt enregistré pour cet équipement.</p>
        <?php else: ?>
          <ul id="eq-historique" class="list-group">
            <?php foreach ($prets as $pret): ?>
              <li class="list-group-item">
                <strong><?= e($pret['emprunteur']) ?></strong>
                · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                <?php if (!empty($pret['date_retour_effective'])): ?>
                  · rendu le <strong><?= e($pret['date_retour_effective']) ?></strong>
                <?php else: ?>
                  · <em>en cours</em>
                <?php endif; ?>
                <?php if (!empty($pret['remarques'])): ?>
                  <div class="small text-body-secondary mt-1"><?= e($pret['remarques']) ?></div>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </main>


  <footer class="border-top py-3 mt-5 text-center text-body-secondary">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
