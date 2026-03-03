<?php
// ============================================================
//  Fichier : add_prescription.php  (Tâche 4)
// ============================================================
require_once __DIR__ . '/connexion.php';

$success = $error = '';
// Pré-sélection depuis list_visite.php
$preselect_visite = (int)($_GET['id_visite'] ?? 0);

// ── Traitement du formulaire ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_visite      = (int)($_POST['id_visite']      ?? 0);
    $id_medicament  = (int)($_POST['id_medicament']  ?? 0);
    $posologie      = trim($_POST['posologie']        ?? '');

    if (!$id_visite || !$id_medicament || !$posologie) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO prescription (posologie, id_visite, id_medicament)
             VALUES (:posologie, :id_visite, :id_medicament)'
        );
        $stmt->execute([
            ':posologie'     => $posologie,
            ':id_visite'     => $id_visite,
            ':id_medicament' => $id_medicament,
        ]);
        $success = 'Prescription enregistrée avec succès ! (ID : ' . $pdo->lastInsertId() . ')';
    }
}

// ── Listes déroulantes ───────────────────────────────────────
// Visites avec infos patient + date pour faciliter l'identification
$visites = $pdo->query(
    'SELECT v.id_visite, v.date_visite, v.symptomes,
            p.nom AS p_nom, p.prenom AS p_prenom,
            d.nom AS d_nom, d.prenom AS d_prenom
     FROM visite v
     JOIN patient p ON p.id_patient = v.id_patient
     JOIN docteur d ON d.id_docteur = v.id_docteur
     ORDER BY v.date_visite DESC'
)->fetchAll();

$medicaments = $pdo->query('SELECT id_medicament, nom, forme FROM medicament ORDER BY nom')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une prescription — Cabinet Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .card-header { border-radius: 12px 12px 0 0 !important; }
    </style>
</head>
<body>

<!-- ── Navbar ── -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-hospital me-2"></i>Cabinet Médical</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="list_visite.php"><i class="bi bi-calendar3 me-1"></i>Visites</a></li>
                <li class="nav-item"><a class="nav-link active" href="list_patient.php"><i class="bi bi-people me-1"></i>Patients</a></li>
                <li class="nav-item"><a class="nav-link" href="add_visite.php"><i class="bi bi-calendar-plus me-1"></i>Nouvelle visite</a></li>
                <li class="nav-item"><a class="nav-link active" href="add_prescription.php"><i class="bi bi-prescription2 me-1"></i>Nouvelle prescription</a></li>
                <li class="nav-item"><a class="nav-link" href="list_prescription.php"><i class="bi bi-list-ul me-1"></i>Prescriptions</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ── Contenu ── -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-prescription2 me-2"></i>Nouvelle prescription médicale</h5>
                </div>
                <div class="card-body p-4">

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($visites)): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-info-circle me-2"></i>Aucune visite enregistrée.
                            <a href="add_visite.php" class="alert-link">Créer une visite d'abord.</a>
                        </div>
                    <?php else: ?>

                    <form method="POST" novalidate>

                        <!-- Visite associée -->
                        <div class="mb-3">
                            <label for="id_visite" class="form-label fw-semibold">Visite médicale</label>
                            <select class="form-select" id="id_visite" name="id_visite" required>
                                <option value="">— Sélectionner une visite —</option>
                                <?php foreach ($visites as $v): ?>
                                    <option value="<?= $v['id_visite'] ?>"
                                        <?= (($_POST['id_visite'] ?? $preselect_visite) == $v['id_visite']) ? 'selected' : '' ?>>
                                        #<?= $v['id_visite'] ?> — <?= htmlspecialchars($v['date_visite']) ?>
                                        | Patient : <?= htmlspecialchars($v['p_nom'] . ' ' . $v['p_prenom']) ?>
                                        | Dr <?= htmlspecialchars($v['d_nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text text-muted">Sélectionnez la visite à laquelle rattacher cette prescription.</div>
                        </div>

                        <!-- Médicament -->
                        <div class="mb-3">
                            <label for="id_medicament" class="form-label fw-semibold">Médicament</label>
                            <select class="form-select" id="id_medicament" name="id_medicament" required>
                                <option value="">— Sélectionner un médicament —</option>
                                <?php foreach ($medicaments as $m): ?>
                                    <option value="<?= $m['id_medicament'] ?>"
                                        <?= (($_POST['id_medicament'] ?? '') == $m['id_medicament']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m['nom']) ?> (<?= htmlspecialchars($m['forme']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Posologie -->
                        <div class="mb-4">
                            <label for="posologie" class="form-label fw-semibold">Posologie</label>
                            <input type="text" class="form-control" id="posologie" name="posologie"
                                   placeholder="Ex : 1 comprimé matin et soir pendant 7 jours"
                                   value="<?= htmlspecialchars($_POST['posologie'] ?? '') ?>" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save me-2"></i>Enregistrer la prescription
                            </button>
                            <a href="list_prescription.php" class="btn btn-outline-secondary">
                                <i class="bi bi-list-ul me-2"></i>Voir les prescriptions
                            </a>
                        </div>

                    </form>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>