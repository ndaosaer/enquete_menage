<?php
require_once('connexion.php');
$id = $_GET['id'];

$menage = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM menage WHERE id_menage = $id")
);

$membres = mysqli_query(
    $conn,
    "SELECT * FROM membre_menage WHERE id_menage = $id"
);

include 'header.php';
?>

<h2>Membres du ménage : <?= $menage['nom_chef'] ?></h2>

<a href="ajouter_membre.php?id=<?= $id ?>" class="btn">
    Ajouter un membre
</a>

<table>
<tr>
<th>Prénom</th>
<th>Sexe</th>
<th>Âge</th>
<th>Scolarisé</th>
<th>Niveau</th>
<th>Lien</th>
</tr>

<?php while ($m = mysqli_fetch_assoc($membres)) { ?>
<tr>
<td><?= $m['prenom'] ?></td>
<td><?= $m['sexe'] ?></td>
<td><?= $m['age'] ?></td>
<td><?= $m['scolarise'] ? 'Oui' : 'Non' ?></td>
<td><?= $m['niveau_etude'] ?></td>
<td><?= $m['lien_chef'] ?></td>
</tr>
<?php } ?>

</table>

<?php include 'footer.php'; ?>