<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
$title = 'Équipements';
$pageActive = 'liste';
include __DIR__ . '/inc/header.php';
?>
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

    <?php include __DIR__ . '/inc/footer.php'; ?>
  
