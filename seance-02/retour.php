<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

$pretId = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$equipementId = filter_input(INPUT_POST, 'equipement_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$pretId || !$equipementId) {
    http_response_code(400);
    exit('Paramètres invalides.');
}

$pdo = connecter();

try {
    $pdo->beginTransaction();

    $stmtPret = $pdo->prepare(
        'UPDATE prets
         SET date_retour_effective = :date_retour
         WHERE id = :pret_id
           AND equipement_id = :equipement_id
           AND date_retour_effective IS NULL'
    );
    $stmtPret->execute([
        ':date_retour'   => date('Y-m-d'),
        ':pret_id'       => $pretId,
        ':equipement_id' => $equipementId,
    ]);

    if ($stmtPret->rowCount() !== 1) {
        throw new RuntimeException('Prêt introuvable ou déjà clôturé.');
    }

    $stmtEq = $pdo->prepare(
        "UPDATE equipements
         SET etat = 'Disponible'
         WHERE id = :equipement_id"
    );
    $stmtEq->execute([':equipement_id' => $equipementId]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(409);
    exit("Impossible d'enregistrer le retour.");
}

header('Location: detail.php?id=' . $equipementId);
exit;
