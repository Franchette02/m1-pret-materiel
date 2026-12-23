<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Détail équipement | Prêt de matériel</title>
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
              <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <div class="mb-3">
      <a href="liste.html" class="link-secondary text-decoration-none">← Retour à la liste</a>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <h2 id="eq-titre" class="h4 mb-0">VP-001 · Vidéo Projecteur</h2>
          <span id="eq-etat" class="badge text-bg-success">Disponible</span>
        </div>
        <p id="eq-infos" class="text-body-secondary mb-3">Salle B12 · acheté en 2023</p>
        <a id="eq-emprunter" href="formulaire.html?ref=VP-001" class="btn btn-primary">Emprunter</a>
      </div>
    </div>

    <section aria-labelledby="titre-historique">
      <h3 id="titre-historique" class="h5 mb-3">Historique des prêts</h3>
      <ul id="eq-historique" class="list-group">
        <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
        <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
      </ul>
    </section>
  </main>

  <footer class="border-top py-3 mt-5 text-center text-body-secondary">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const equipements = {
      "VP-001": {
        designation: "Vidéo Projecteur",
        etat: "Disponible",
        badgeClass: "text-bg-success",
        infos: "Salle B12 · acheté en 2023",
        historique: ["Rakoto · 12/11 → 14/11", "Rasoa · 03/11 → 05/11"]
      },
      "VP-002": {
        designation: "Ordinateur portable",
        etat: "Prêté",
        badgeClass: "text-bg-warning",
        infos: "Bureau info · acheté en 2024",
        historique: ["Andry · 10/11 → 18/11"]
      },
      "VP-003": {
        designation: "Caméra HD",
        etat: "En panne",
        badgeClass: "text-bg-danger",
        infos: "Studio · en attente de réparation",
        historique: ["Miora · 01/11 → 02/11"]
      },
      "VP-004": {
        designation: "Clavier",
        etat: "Disponible",
        badgeClass: "text-bg-success",
        infos: "Salle A04 · acheté en 2025",
        historique: ["Hery · 05/11 → 06/11"]
      }
    };

    const params = new URLSearchParams(window.location.search);
    const refDemandee = params.get("ref") || "VP-001";
    const ref = Object.prototype.hasOwnProperty.call(equipements, refDemandee) ? refDemandee : "VP-001";
    const eq = equipements[ref];

    document.title = `${ref} · ${eq.designation} | Prêt de matériel`;
    document.getElementById("eq-titre").textContent = `${ref} · ${eq.designation}`;
    document.getElementById("eq-infos").textContent = eq.infos;
    document.getElementById("eq-emprunter").href = `formulaire.html?ref=${encodeURIComponent(ref)}`;

    const badge = document.getElementById("eq-etat");
    badge.textContent = eq.etat;
    badge.className = `badge ${eq.badgeClass}`;

    const ul = document.getElementById("eq-historique");
    ul.replaceChildren(
      ...eq.historique.map((ligne) => {
        const li = document.createElement("li");
        li.className = "list-group-item";
        li.textContent = ligne;
        return li;
      })
    );
  </script>
</body>
</html>
