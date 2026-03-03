<?php
// ============================================================
//  Fichier : list_prescription.php  (Tâche 5)
// ============================================================
require_once __DIR__ . '/connexion.php';

// Jointures : prescription ← visite ← patient/docteur + medicament
$sql = '
    SELECT
        pr.id_prescription,
        pr.posologie,
        v.date_visite,
        v.symptomes,
        CONCAT(p.nom, " ", p.prenom) AS patient_nom,
        CONCAT("Dr ", d.nom, " ", d.prenom) AS docteur_nom,
        d.specialite,
        m.nom   AS medicament_nom,
        m.forme AS medicament_forme
    FROM prescription pr
    JOIN visite     v  ON v.id_visite      = pr.id_visite
    JOIN patient    p  ON p.id_patient     = v.id_patient
    JOIN docteur    d  ON d.id_docteur     = v.id_docteur
    JOIN medicament m  ON m.id_medicament  = pr.id_medicament
    ORDER BY v.date_visite DESC, pr.id_prescription DESC
';
$prescriptions = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des prescriptions — Cabinet Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .table thead th { background: #0d6efd; color: #fff; border: none; }
        .badge-forme { font-size: .75rem; }
        .symptomes-cell { max-width: 220px; white-space: normal; font-size: .875rem; }
    </style>
</head>
<body>

<!-- ── Navbar ── -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-hospital me-2"></i>Cabinet Médical</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="list_visite.php"><i class="bi bi-calendar3 me-1"></i>Visites</a></li>
                <li class="nav-item"><a class="nav-link active" href="list_patient.php"><i class="bi bi-people me-1"></i>Patients</a></li>
                <li class="nav-item"><a class="nav-link" href="add_visite.php"><i class="bi bi-calendar-plus me-1"></i>Nouvelle visite</a></li>
                <li class="nav-item"><a class="nav-link" href="add_prescription.php"><i class="bi bi-prescription2 me-1"></i>Nouvelle prescription</a></li>
                <li class="nav-item"><a class="nav-link active" href="list_prescription.php"><i class="bi bi-list-ul me-1"></i>Prescriptions</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ── Contenu ── -->
<div class="container py-5">

    <!-- En-tête avec bouton Nouvel ajout (Tâche 5) -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Liste des prescriptions</h4>
            <small class="text-muted"><?= count($prescriptions) ?> prescription(s) enregistrée(s)</small>
        </div>
        <a href="add_prescription.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Nouvel ajout
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <?php if (empty($prescriptions)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox display-4 d-block mb-3"></i>
                    <p class="mb-2">Aucune prescription enregistrée pour le moment.</p>
                    <a href="add_prescription.php" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i>Créer la première prescription
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><i class="bi bi-calendar3 me-1"></i>Date visite</th>
                                <th><i class="bi bi-person me-1"></i>Patient</th>
                                <th><i class="bi bi-person-badge me-1"></i>Médecin</th>
                                <th><i class="bi bi-activity me-1"></i>Symptômes</th>
                                <th><i class="bi bi-capsule me-1"></i>Médicament</th>
                                <th><i class="bi bi-prescription me-1"></i>Posologie</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prescriptions as $i => $pr): ?>
                            <tr>
                                <td class="text-muted small"><?= $pr['id_prescription'] ?></td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars(
                                            date('d/m/Y', strtotime($pr['date_visite']))
                                        ) ?>
                                    </span>
                                </td>

                                <td class="fw-semibold"><?= htmlspecialchars($pr['patient_nom']) ?></td>

                                <td>
                                    <div><?= htmlspecialchars($pr['docteur_nom']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($pr['specialite']) ?></small>
                                </td>

                                <td class="symptomes-cell text-secondary">
                                    <?php
                                        $s = htmlspecialchars($pr['symptomes']);
                                        echo (mb_strlen($s) > 80) ? mb_substr($s, 0, 80) . '…' : $s;
                                    ?>
                                </td>

                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($pr['medicament_nom']) ?></div>
                                    <span class="badge bg-info text-dark badge-forme">
                                        <?= htmlspecialchars($pr['medicament_forme']) ?>
                                    </span>
                                </td>

                                <td><?= htmlspecialchars($pr['posologie']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div><!-- /container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>