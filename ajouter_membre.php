<?php
require_once('connexion.php');
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "INSERT INTO membre_menage (
        id_menage, prenom, sexe, age,
        scolarise, niveau_etude, lien_chef
    ) VALUES (
        '{$_POST['id_menage']}',
        '{$_POST['prenom']}',
        '{$_POST['sexe']}',
        '{$_POST['age']}',
        '{$_POST['scolarise']}',
        '{$_POST['niveau_etude']}',
        '{$_POST['lien_chef']}'
    )";

    mysqli_query($conn, $sql);

    header('Location: membres_menage.php?id=' . $_POST['id_menage']);
    exit;
}

include 'header.php';
?>

<h2>Ajouter un membre</h2>

<form method="post" class="form">

<input type="hidden" name="id_menage" value="<?= $id ?>">

<input name="prenom" placeholder="Prénom" required>

<select name="sexe">
    <option>M</option>
    <option>F</option>
</select>

<input type="number" name="age" placeholder="Âge" required>

<select name="scolarise">
    <option value="1">Oui</option>
    <option value="0">Non</option>
</select>

<select name="niveau_etude">
    <option>Aucun</option>
    <option>Primaire</option>
    <option>Secondaire</option>
    <option>Superieur</option>
</select>

<select name="lien_chef">
    <option>Chef</option>
    <option>Conjoint</option>
    <option>Enfant</option>
    <option>Autre</option>
</select>

<button type="submit">Enregistrer</button>

</form>

<?php include 'footer.php'; ?>