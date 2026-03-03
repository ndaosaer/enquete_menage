<?php
$hote  = 'localhost';
$login = 'root';
$mdp   = '';
$base  = 'enquete_menage';

$conn = mysqli_connect($hote, $login, $mdp, $base);

if (!$conn) {
    die('Erreur de connexion : ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>