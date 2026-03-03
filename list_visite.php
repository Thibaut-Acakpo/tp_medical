<?php
// ============================================================
//  Fichier : list_visite.php
// ============================================================
require_once __DIR__ . '/connexion.php';

$message = '';

// ── Supprimer ────────────────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && !empty($_GET['id'])) {
    // Les prescriptions liées sont supprimées automatiquement (ON DELETE CASCADE)
    $stmt = $pdo->prepare('DELETE FROM visite WHERE id_visite = ?');
    $stmt->execute([(int)$_GET['id']]);
    $message = ['type' => 'danger', 'texte' => 'Visite supprimée avec succès.'];
}

// ── Message depuis add_visite ─────────────────────────────────
if (isset($_GET['msg'])) {
    $message = ['type' => 'success', 'texte' => htmlspecialchars($_GET['msg'])];
}

// ── Liste ─────────────────────────────────────────────────────
$sql = '
    SELECT
        v.id_visite,
        v.date_visite,
        v.symptomes,
        CONCAT(p.nom, " ", p.prenom) AS patient_nom,
        p.ville,
        CONCAT("Dr ", d.nom, " ", d.prenom) AS docteur_nom,
        d.specialite
    FROM visite v
    JOIN patient p ON p.id_patient = v.id_patient
    JOIN docteur d ON d.id_docteur = v.id_docteur
    ORDER BY v.date_visite DESC
';
$visites = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des visites — Cabinet Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .table thead th { background: #0d6efd; color: #fff; border: none; }
        .symptomes-cell { max-width: 250px; white-space: normal; font-size: .875rem; }
    </style>
</head>
<body>

<!-- ── Navbar ── -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-hospital me-2"></i>Cabinet Médical</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="list_visite.php"><i class="bi bi-calendar3 me-1"></i>Visites</a></li>
                <li class="nav-item"><a class="nav-link" href="list_patient.php"><i class="bi bi-people me-1"></i>Patients</a></li>
                <li class="nav-item"><a class="nav-link" href="add_visite.php"><i class="bi bi-calendar-plus me-1"></i>Nouvelle visite</a></li>
                <li class="nav-item"><a class="nav-link" href="add_prescription.php"><i class="bi bi-prescription2 me-1"></i>Nouvelle prescription</a></li>
                <li class="nav-item"><a class="nav-link" href="list_prescription.php"><i class="bi bi-list-ul me-1"></i>Prescriptions</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ── Contenu ── -->
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold">
                <i class="bi bi-calendar3 me-2 text-primary"></i>Liste des visites médicales
            </h4>
            <small class="text-muted"><?= count($visites) ?> visite(s) enregistrée(s)</small>
        </div>
        <a href="add_visite.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Nouvelle visite
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $message['type'] ?> alert-dismissible fade show" role="alert">
            <i class="bi bi-<?= $message['type'] === 'success' ? 'check-circle' : 'trash' ?> me-2"></i>
            <?= $message['texte'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">
            <?php if (empty($visites)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-calendar-x display-4 d-block mb-3"></i>
                    <p class="mb-2">Aucune visite enregistrée pour le moment.</p>
                    <a href="add_visite.php" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i>Enregistrer la première visite
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><i class="bi bi-calendar3 me-1"></i>Date</th>
                                <th><i class="bi bi-person me-1"></i>Patient</th>
                                <th><i class="bi bi-geo-alt me-1"></i>Ville</th>
                                <th><i class="bi bi-person-badge me-1"></i>Médecin</th>
                                <th><i class="bi bi-activity me-1"></i>Symptômes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($visites as $v): ?>
                            <tr>
                                <td class="text-muted small"><?= $v['id_visite'] ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= date('d/m/Y', strtotime($v['date_visite'])) ?>
                                    </span>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($v['patient_nom']) ?></td>
                                <td class="text-muted small">
                                    <i class="bi bi-geo-alt-fill text-secondary me-1"></i>
                                    <?= htmlspecialchars($v['ville']) ?>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($v['docteur_nom']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($v['specialite']) ?></small>
                                </td>
                                <td class="symptomes-cell text-secondary">
                                    <?php
                                        $s = htmlspecialchars($v['symptomes']);
                                        echo mb_strlen($s) > 80 ? mb_substr($s, 0, 80) . '…' : $s;
                                    ?>
                                </td>
                                <td class="d-flex gap-1">
                                    <!-- Prescrire -->
                                    <a href="add_prescription.php?id_visite=<?= $v['id_visite'] ?>"
                                       class="btn btn-sm btn-success"
                                       title="Ajouter une prescription">
                                        <i class="bi bi-prescription2"></i> Prescrire
                                    </a>
                                    <!-- Supprimer -->
                                    <a href="list_visite.php?action=supprimer&id=<?= $v['id_visite'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Supprimer cette visite ? Les prescriptions associées seront également supprimées.')">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>