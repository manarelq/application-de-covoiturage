<?php
if(isset($_POST['email'])&& isset($_POST['mot_de_pass']))//verifier les informations du formulaire
//connexion a la base de donnee 
$serveur = "localhost";
$utilisateur = "root";
$motDePasse = "";
$nomBaseDeDonnees = "connexion_db";


$connexion = new mysqli($serveur, $utilisateur, $motDePasse, $nomBaseDeDonnees);

// Vérifier la connexion
if ($connexion->connect_error) {
    die("Échec de la connexion à la base de données : " . $connexion->connect_error);
}
?>
