<?php
include 'connexion.php';
echo "Connexion réussie !"; // Debug: Vérification de la connexion à la base de données

if (isset($_POST['submit'])) {

    $date_visite   = mysqli_real_escape_string($connexion, trim($_POST['nom']));
    $prix = mysqli_real_escape_string($connexion, trim($_POST['description']));
   echo "Date de visite : " . $date_visite . "<br>";
    echo "prix : " . $prix . "<br>"; 
    echo "Année : " . $annee . "<br>";

    if (!empty($nom)) {
        $requete = "INSERT INTO oeuvre (nom, description, annee)
                    VALUES ('$nom', '$description', '$annee')";
        $execution = mysqli_query($connexion, $requete);

        if ($execution) {
            header("location: index.php");
        } else {
            echo "Erreur lors de l'insertion : " . mysqli_error($connexion);
        }
    } else {
        echo "Le nom de l'oeuvre est obligatoire.";
    }
} else {
    header("location: create.php");
}
?>