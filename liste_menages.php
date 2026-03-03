<?php
require_once('connexion.php');
include 'header.php';

$result = mysqli_query($conn, "SELECT * FROM menage");
?>

<h2>Liste des ménages</h2>

<a href="ajouter_menage.php" class="btn">Ajouter un ménage</a>

<table>
<tr>
    <th>Code</th>
    <th>Nom du chef</th>
    <th>Région</th>
    <th>Commune</th>
    <th>Nb membres</th>
    <th>Revenu</th>
    <th>Électricité</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['code_menage'] ?></td>
    <td><?= $row['nom_chef'] ?></td>
    <td><?= $row['region'] ?></td>
    <td><?= $row['commune'] ?></td>
    <td><?= $row['nb_membres'] ?></td>
    <td><?= number_format($row['revenu_mensuel'], 0, ' ', ' ') ?> FCFA</td>
    <td><?= $row['electricite'] ? 'Oui' : 'Non' ?></td>
    <td>
        <a href="membres_menage.php?id=<?= $row['id_menage'] ?>">
            Voir membres
        </a>
    </td>
</tr>
<?php } ?>

</table>

<?php include 'footer.php'; ?>