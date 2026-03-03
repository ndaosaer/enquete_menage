<?php
require_once('connexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "INSERT INTO menage (
        code_menage, nom_chef, sexe_chef, age_chef,
        region, commune, nb_membres, revenu_mensuel,
        type_logement, source_eau, electricite, date_enquete
    ) VALUES (
        '{$_POST['code_menage']}',
        '{$_POST['nom_chef']}',
        '{$_POST['sexe_chef']}',
        '{$_POST['age_chef']}',
        '{$_POST['region']}',
        '{$_POST['commune']}',
        '{$_POST['nb_membres']}',
        '{$_POST['revenu_mensuel']}',
        '{$_POST['type_logement']}',
        '{$_POST['source_eau']}',
        '{$_POST['electricite']}',
        '{$_POST['date_enquete']}'
    )";

    mysqli_query($conn, $sql);
    header('Location: liste_menages.php');
    exit;
}

include 'header.php';
?>

<h2>Ajouter un ménage</h2>

<form method="post" class="form" id="formMenage">

<input name="code_menage" id="code_menage" placeholder="Code (auto)" required>

<input name="nom_chef" placeholder="Nom du chef" required>

<select name="sexe_chef" required>
    <option value="">-- Sexe --</option>
    <option>Masculin</option>
    <option>Feminin</option>
</select>

<input type="number" name="age_chef" id="age_chef" 
       placeholder="Âge" min="18" max="100" required>

<select name="region" id="region" required>
    <option value="">-- Région --</option>
</select>

<select name="commune" id="commune" required>
    <option value="">-- Commune --</option>
</select>

<input type="number" name="nb_membres" id="nb_membres"
       placeholder="Nombre de membres" min="1" required>

<input type="number" name="revenu_mensuel" id="revenu"
       placeholder="Revenu mensuel" min="0">

<select name="type_logement" required>
    <option>Maison</option>
    <option>Appartement</option>
    <option>Case</option>
    <option>Autre</option>
</select>

<select name="source_eau" required>
    <option>Robinet</option>
    <option>Puits</option>
    <option>Forage</option>
    <option>Autre</option>
</select>

<select name="electricite" required>
    <option value="1">Oui</option>
    <option value="0">Non</option>
</select>

<input type="date" name="date_enquete" id="date_enquete" required>

<button type="submit">Enregistrer</button>

</form>

<?php include 'footer.php'; ?>