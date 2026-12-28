<?php
$title = $title ?? 'Prêt de matériel';
$pageActive = $pageActive ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= e($title) ?> | Prêt de matériel</title>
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
  <a class="nav-link<?= $pageActive === 'liste' ? ' active text-primary fw-semibold" aria-current="page' : '' ?>" href="liste.php">Équipements</a>
</li>
<li class="nav-item">
  <a class="nav-link<?= $pageActive === 'formulaire' ? ' active text-primary fw-semibold" aria-current="page' : '' ?>" href="formulaire.php">Nouveau prêt</a>
</li>

          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main class="container my-4">
