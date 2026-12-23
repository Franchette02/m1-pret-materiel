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
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal" aria-controls="navPrincipal" aria-expanded="false" aria-label="Basculer la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPrincipal">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="liste.html">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2 class="mb-3">Nouveau prêt</h2>
    <form action="#" method="post" class="row g-3">

      <div class="col-12">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" required>
      </div>

      <div class="col-12">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>

      <div class="col-12">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select">
          <option value="VP-001">Vidéo Projecteur</option>
          <option value="VP-002">Ordinateur portable</option>
          <option value="VP-003">Caméra HD</option>
          <option value="VP-004">Clavier</option>
        </select>
      </div>

      <div class="col-md-6">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label for="date_retour" class="form-label">Retour prévu</label>
        <input type="date" id="date_retour" name="date_retour" class="form-control" required>
      </div>

      <div class="col-12">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"></textarea>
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
