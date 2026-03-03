<?php
// ============================================================
//  Fichier : edit_patient.php
// ============================================================
require_once __DIR__ . '/connexion.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: list_patient.php'); exit; }

// Récupérer le patient
$stmt = $pdo->prepare('SELECT * FROM patient WHERE id_patient = ?');
$stmt->execute([$id]);
$patient = $stmt->fetch();
if (!$patient) { header('Location: list_patient.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom    = trim($_POST['nom']    ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $ville  = trim($_POST['ville']  ?? '');

    if (!$nom || !$prenom || !$ville) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare('UPDATE patient SET nom=?, prenom=?, ville=? WHERE id_patient=?');
        $stmt->execute([$nom, $prenom, $ville, $id]);
        header('Location: list_patient.php?msg=Patient+modifié+avec+succès.');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier un patient — Cabinet Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-hospital me-2"></i>Cabinet Médical</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="list_visite.php"><i class="bi bi-calendar3 me-1"></i>Visites</a></li>
                <li class="nav-item"><a class="nav-link" href="add_visite.php"><i class="bi bi-calendar-plus me-1"></i>Nouvelle visite</a></li>
                <li class="nav-item"><a class="nav-link" href="add_prescription.php"><i class="bi bi-prescription2 me-1"></i>Nouvelle prescription</a></li>
                <li class="nav-item"><a class="nav-link" href="list_prescription.php"><i class="bi bi-list-ul me-1"></i>Prescriptions</a></li>
                <li class="nav-item"><a class="nav-link active" href="list_patient.php"><i class="bi bi-people me-1"></i>Patients</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Modifier le patient</h5>
                </div>
                <div class="card-body p-4">

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nom</label>
                            <input type="text" name="nom" class="form-control"
                                   value="<?= htmlspecialchars($_POST['nom'] ?? $patient['nom']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Prénom</label>
                            <input type="text" name="prenom" class="form-control"
                                   value="<?= htmlspecialchars($_POST['prenom'] ?? $patient['prenom']) ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Ville</label>
                            <input type="text" name="ville" class="form-control"
                                   value="<?= htmlspecialchars($_POST['ville'] ?? $patient['ville']) ?>" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning px-4">
                                <i class="bi bi-save me-2"></i>Enregistrer les modifications
                            </button>
                            <a href="list_patient.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Annuler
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