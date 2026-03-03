<?php
require_once('connexion.php');
include 'header.php';

/* Mini statistiques dynamiques */
$total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM menage"))[0];
$avecElec = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM menage WHERE electricite=1"))[0];
$moyRevenu = mysqli_fetch_row(mysqli_query($conn,"SELECT AVG(revenu_mensuel) FROM menage"))[0];
?>

<section class="hero">
    <div class="hero-text">
        <h1>Système de Gestion des Enquêtes Ménages</h1>
        <p>
            Plateforme numérique permettant la collecte,
            l’analyse et la visualisation des données socio-économiques
            des ménages au Sénégal.
        </p>

        <div class="hero-buttons">
            <a href="ajouter_menage.php" class="btn">Commencer une enquête</a>
            <a href="statistiques.php" class="btn btn-secondary">Voir statistiques</a>
        </div>
    </div>

    <div class="hero-image">
        <img src="img/banner.jfif" alt="Enquête ménages">
    </div>
</section>

<!-- ================= KPI ================= -->

<section class="home-kpi">
    <div class="kpi-card">
        <h3><?= $total ?></h3>
        <p>Ménages enregistrés</p>
    </div>

    <div class="kpi-card">
        <h3><?= $avecElec ?></h3>
        <p>Avec électricité</p>
    </div>

    <div class="kpi-card">
        <h3><?= number_format($moyRevenu,0,' ',' ') ?> FCFA</h3>
        <p>Revenu moyen</p>
    </div>
</section>

<!-- ================= PRESENTATION ================= -->

<section class="presentation">
    <h2>Présentation du Projet</h2>

    <p>
        Cette application web a été développée dans le cadre du module
        Développement Web. Elle simule un système national de collecte
        des données ménages permettant d’analyser les conditions de vie,
        les revenus, la composition familiale et l’accès aux services essentiels.
    </p>

    <div class="features">
        <div class="feature">
            <img src="img/famille.jfif">
            <h4>Gestion des ménages</h4>
            <p>Enregistrement structuré des chefs de ménage et de leurs membres.</p>
        </div>

        <div class="feature">
            <img src="img/enquete.jfif">
            <h4>Collecte terrain</h4>
            <p>Interface optimisée pour la saisie rapide des données d’enquête.</p>
        </div>

        <div class="feature">
            <img src="img/statistiques.png">
            <h4>Analyse statistique</h4>
            <p>Visualisation graphique dynamique grâce à Chart.js.</p>
        </div>

        <div class="feature">
            <img src="img/habitat.jfif">
            <h4>Conditions de vie</h4>
            <p>Étude des types de logement, accès à l’eau et à l’électricité.</p>
        </div>
    </div>
</section>

<!-- ================= IMPORTANCE ================= -->

<section class="importance">
    <h2>Importance Sociale</h2>
    <p>
        Les enquêtes ménages constituent un outil fondamental pour la
        planification stratégique, la lutte contre la pauvreté et
        l’élaboration des politiques publiques.
        Ce système démontre comment les technologies web peuvent
        améliorer la fiabilité, la centralisation et l’analyse des données sociales.
    </p>
</section>

<?php include 'footer.php'; ?>