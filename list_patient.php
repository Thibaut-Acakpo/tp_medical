<?php
// ============================================================
//  Fichier : list_patient.php
// ============================================================
require_once __DIR__ . '/connexion.php';

$message = '';

// ── Supprimer ────────────────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && !empty($_GET['id'])) {
    $stmt = $pdo->prepare('DELETE FROM patient WHERE id_patient = ?');
    $stmt->execute([(int)$_GET['id']]);
    $message = ['type' => 'danger', 'texte' => 'Patient supprimé avec succès.'];
}

// ── Activer / Désactiver ─────────────────────────────────────
if (isset($_GET['action']) && in_array($_GET['action'], ['activer','desactiver']) && !empty($_GET['id'])) {
    $statut = $_GET['action'] === 'activer' ? 1 : 0;
    $stmt = $pdo->prepare('UPDATE patient SET actif = ? WHERE id_patient = ?');
    $stmt->execute([$statut, (int)$_GET['id']]);
    $message = ['type' => 'success', 'texte' => 'Patient ' . ($_GET['action'] === 'activer' ? 'activé' : 'désactivé') . ' avec succès.'];
}

// ── Message POST (depuis add/edit) ───────────────────────────
if (isset($_GET['msg'])) {
    $message = ['type' => 'success', 'texte' => htmlspecialchars($_GET['msg'])];
}

// ── Liste ────────────────────────────────────────────────────
$patients = $pdo->query('SELECT * FROM patient ORDER BY nom ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des patients — Cabinet Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .table thead th { background: #212529; color: #fff; border: none; }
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
                <li class="nav-item"><a class="nav-link" href="list_visite.php"><i class="bi bi-calendar3 me-1"></i>Visites</a></li>
                <li class="nav-item"><a class="nav-link active" href="list_patient.php"><i class="bi bi-people me-1"></i>Patients</a></li>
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
        <h4 class="mb-0 fw-bold"><i class="bi bi-people me-2 text-primary"></i>Liste des patients</h4>
        <a href="add_patient.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Nouvel ajout
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $message['type'] ?> alert-dismissible fade show" role="alert">
            <?= $message['texte'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">
            <?php if (empty($patients)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-people display-4 d-block mb-3"></i>
                    <p class="mb-2">Aucun patient enregistré.</p>
                    <a href="add_patient.php" class="btn btn-sm btn-outline-primary">Ajouter un patient</a>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Ville</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($patients as $p): ?>
                        <tr>
                            <td><?= $p['id_patient'] ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($p['nom']) ?></td>
                            <td><?= htmlspecialchars($p['prenom']) ?></td>
                            <td><?= htmlspecialchars($p['ville']) ?></td>
                            <td>
                                <?php if ($p['actif']): ?>
                                    <span class="badge bg-success">Actif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td class="d-flex gap-1">
                                <!-- Modifier -->
                                <a href="edit_patient.php?id=<?= $p['id_patient'] ?>"
                                   class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i> Modifier
                                </a>
                                <!-- Activer / Désactiver -->
                                <?php if ($p['actif']): ?>
                                    <a href="list_patient.php?action=desactiver&id=<?= $p['id_patient'] ?>"
                                       class="btn btn-sm btn-secondary"
                                       onclick="return confirm('Désactiver ce patient ?')">
                                        <i class="bi bi-toggle-off"></i> Désactiver
                                    </a>
                                <?php else: ?>
                                    <a href="list_patient.php?action=activer&id=<?= $p['id_patient'] ?>"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-toggle-on"></i> Activer
                                    </a>
                                <?php endif; ?>
                                <!-- Supprimer -->
                                <a href="list_patient.php?action=supprimer&id=<?= $p['id_patient'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Supprimer définitivement ce patient ?')">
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