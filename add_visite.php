<?php
// ============================================================
//  Fichier : add_visite.php  (Tâche 4)
// ============================================================
// Chemin absolu : garantit que connexion.php est toujours trouvé
require_once __DIR__ . '/connexion.php';

$success = $error = '';

// ── Traitement du formulaire ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_visite = trim($_POST['date_visite'] ?? '');
    $symptomes   = trim($_POST['symptomes']   ?? '');
    $id_docteur  = (int)($_POST['id_docteur'] ?? 0);
    $id_patient  = (int)($_POST['id_patient'] ?? 0);

    if (!$date_visite || !$symptomes || !$id_docteur || !$id_patient) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO visite (date_visite, symptomes, id_docteur, id_patient)
             VALUES (:date_visite, :symptomes, :id_docteur, :id_patient)'
        );
        $stmt->execute([
            ':date_visite' => $date_visite,
            ':symptomes'   => $symptomes,
            ':id_docteur'  => $id_docteur,
            ':id_patient'  => $id_patient,
        ]);
        $success = 'Visite enregistrée avec succès ! (ID : ' . $pdo->lastInsertId() . ')';
    }
}

// ── Listes déroulantes ───────────────────────────────────────
$docteurs = $pdo->query('SELECT id_docteur, nom, prenom, specialite FROM docteur ORDER BY nom')->fetchAll();
$patients = $pdo->query('SELECT id_patient, nom, prenom FROM patient ORDER BY nom')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une visite — Cabinet Médical</title>
    <!-- Bootstrap 5 CDN -->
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
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-hospital me-2"></i>Cabinet Médical</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="list_visite.php"><i class="bi bi-calendar3 me-1"></i>Visites</a></li>
                <li class="nav-item"><a class="nav-link active" href="list_patient.php"><i class="bi bi-people me-1"></i>Patients</a></li>
                <li class="nav-item"><a class="nav-link active" href="add_visite.php"><i class="bi bi-calendar-plus me-1"></i>Nouvelle visite</a></li>
                <li class="nav-item"><a class="nav-link" href="add_prescription.php"><i class="bi bi-prescription2 me-1"></i>Nouvelle prescription</a></li>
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
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Enregistrer une visite médicale</h5>
                </div>
                <div class="card-body p-4">

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>

                        <!-- Date -->
                        <div class="mb-3">
                            <label for="date_visite" class="form-label fw-semibold">Date de la visite</label>
                            <input type="date" class="form-control" id="date_visite" name="date_visite"
                                   value="<?= htmlspecialchars($_POST['date_visite'] ?? date('Y-m-d')) ?>" required>
                        </div>

                        <!-- Médecin -->
                        <div class="mb-3">
                            <label for="id_docteur" class="form-label fw-semibold">Médecin</label>
                            <select class="form-select" id="id_docteur" name="id_docteur" required>
                                <option value="">— Sélectionner un médecin —</option>
                                <?php foreach ($docteurs as $d): ?>
                                    <option value="<?= $d['id_docteur'] ?>"
                                        <?= (($_POST['id_docteur'] ?? '') == $d['id_docteur']) ? 'selected' : '' ?>>
                                        Dr <?= htmlspecialchars($d['nom'] . ' ' . $d['prenom']) ?>
                                        (<?= htmlspecialchars($d['specialite']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Patient -->
                        <div class="mb-3">
                            <label for="id_patient" class="form-label fw-semibold">Patient</label>
                            <select class="form-select" id="id_patient" name="id_patient" required>
                                <option value="">— Sélectionner un patient —</option>
                                <?php foreach ($patients as $p): ?>
                                    <option value="<?= $p['id_patient'] ?>"
                                        <?= (($_POST['id_patient'] ?? '') == $p['id_patient']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Symptômes -->
                        <div class="mb-4">
                            <label for="symptomes" class="form-label fw-semibold">Symptômes</label>
                            <textarea class="form-control" id="symptomes" name="symptomes"
                                      rows="4" placeholder="Décrivez les symptômes rapportés..." required><?= htmlspecialchars($_POST['symptomes'] ?? '') ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-2"></i>Enregistrer la visite
                            </button>
                            <a href="add_prescription.php" class="btn btn-outline-secondary">
                                <i class="bi bi-prescription2 me-2"></i>Ajouter une prescription
                            </a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>