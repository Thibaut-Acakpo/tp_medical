<?php
include "connexion.php";


// Récupérer toutes les visites
$requete = "SELECT*FROM visite v";
$execution = mysqli_query($connexion, $requete);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEDICAL - Liste des Visites</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>


    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold">Liste de toutes les Visites</h4>


        <!-- Alerte de succès pour suppression -->
        <?php if (isset($_GET['delete'])): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                Visite supprimée avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>


        <table class="table table-bordered table-hover mt-3">
            <thead class="table-primary">
                <tr>
                    <th>ID Visite</th>
                    <th>Date de Visite</th>
                    <th>Prix</th>
                    <th>Nom et Prénoms des Patients</th>
                    <th>Posologie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($medical = mysqli_fetch_assoc($execution)): ?>
                    <tr>
                        <td><?php echo $medical['id_visite']; ?></td>
                        <td><?php echo $medical['date_visite']; ?></td>
                        <td><?= htmlspecialchars($medical['nom'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($medical['point_depart']); ?></td>
                        <td><?php echo htmlspecialchars($medical['point_arrivee']); ?></td>
                        <td><?php echo $medical['chauffeur'] ?
                            htmlspecialchars($medical['chauffeur']) : 'Non affecte'; ?></td>
                        
                        <td>
                            <a class="btn btn-danger btn-sm"
                                onclick="return confirm('Etes-vous sur ?')"
                                href="supprimer_course.php?id=<?php echo $medical['id_visite']; ?>">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>