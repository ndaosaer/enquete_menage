<?php
require_once('connexion.php');
include 'header.php';

/* ===============================
   INDICATEURS PRINCIPAUX
================================ */

$total = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM menage"))[0];

$revenuMoyen = mysqli_fetch_row(mysqli_query($conn,
"SELECT AVG(revenu_mensuel) FROM menage"))[0];

$membresMoy = mysqli_fetch_row(mysqli_query($conn,
"SELECT AVG(nb_membres) FROM menage"))[0];

$avecElec = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM menage WHERE electricite = 1"))[0];

$sansElec = $total - $avecElec;

/* ===============================
   MENAGES PAR REGION
================================ */

$resRegion = mysqli_query($conn,
"SELECT region, COUNT(*) total,
 AVG(revenu_mensuel) revenu_moy
 FROM menage
 GROUP BY region");

$regions = [];
$nbParRegion = [];
$revenuParRegion = [];

while($row = mysqli_fetch_assoc($resRegion)){
    $regions[] = $row['region'];
    $nbParRegion[] = $row['total'];
    $revenuParRegion[] = round($row['revenu_moy']);
}

/* ===============================
   TYPE LOGEMENT
================================ */

$resLogement = mysqli_query($conn,
"SELECT type_logement, COUNT(*) total
 FROM menage GROUP BY type_logement");

$logements = [];
$nbLogements = [];

while($row = mysqli_fetch_assoc($resLogement)){
    $logements[] = $row['type_logement'];
    $nbLogements[] = $row['total'];
}
?>

<h2> Tableau de Bord Statistique</h2>

<div class="kpi-container">
    <div class="kpi">Total Ménages<br><strong><?= $total ?></strong></div>
    <div class="kpi">Revenu Moyen<br><strong><?= number_format($revenuMoyen,0,' ',' ') ?> FCFA</strong></div>
    <div class="kpi">Membres Moyens<br><strong><?= round($membresMoy,1) ?></strong></div>
    <div class="kpi">Avec Électricité<br><strong><?= $avecElec ?></strong></div>
</div>

<hr>

<div class="charts-grid">

    <div class="chart-box">
        <h4>Répartition par région</h4>
        <canvas id="barRegion"></canvas>
    </div>

    <div class="chart-box">
        <h4>Accès à l’électricité</h4>
        <canvas id="pieElec"></canvas>
    </div>

    <div class="chart-box">
        <h4>Types de logement</h4>
        <canvas id="doughnutLogement"></canvas>
    </div>

    <div class="chart-box">
        <h4>Revenu moyen par région</h4>
        <canvas id="lineRevenu"></canvas>
    </div>

</div>

<hr>

<h3> Tableau récapitulatif par région</h3>

<table>
<tr>
    <th>Région</th>
    <th>Nombre Ménages</th>
    <th>Revenu Moyen (FCFA)</th>
</tr>

<?php
for($i=0;$i<count($regions);$i++){
    echo "<tr>
            <td>{$regions[$i]}</td>
            <td>{$nbParRegion[$i]}</td>
            <td>".number_format($revenuParRegion[$i],0,' ',' ')."</td>
          </tr>";
}
?>
</table>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* ================= BAR REGION ================= */
new Chart(document.getElementById('barRegion'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($regions) ?>,
        datasets: [{
            label: 'Nombre de ménages',
            data: <?= json_encode($nbParRegion) ?>,
            backgroundColor: '#2563eb'
        }]
    }
});

/* ================= PIE ELECTRICITE ================= */
new Chart(document.getElementById('pieElec'), {
    type: 'pie',
    data: {
        labels: ['Avec électricité', 'Sans électricité'],
        datasets: [{
            data: [<?= $avecElec ?>, <?= $sansElec ?>],
            backgroundColor: ['#10b981','#ef4444']
        }]
    }
});

/* ================= DOUGHNUT LOGEMENT ================= */
new Chart(document.getElementById('doughnutLogement'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($logements) ?>,
        datasets: [{
            data: <?= json_encode($nbLogements) ?>,
            backgroundColor: ['#3b82f6','#8b5cf6','#f59e0b','#ef4444']
        }]
    }
});

/* ================= LINE REVENU ================= */
new Chart(document.getElementById('lineRevenu'), {
    type: 'line',
    data: {
        labels: <?= json_encode($regions) ?>,
        datasets: [{
            label: 'Revenu moyen',
            data: <?= json_encode($revenuParRegion) ?>,
            borderColor: '#14b8a6',
            fill: false,
            tension: 0.3
        }]
    }
});
</script>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// Configuration globale moderne
Chart.defaults.font.family = 'Arial';
Chart.defaults.font.size = 13;
Chart.defaults.plugins.legend.position = 'bottom';

const commonOptions = {
    responsive: true,
    maintainAspectRatio: false,
    animation: {
        duration: 1200
    },
    plugins: {
        legend: {
            labels: {
                padding: 15
            }
        }
    }
};

/* ================= BAR REGION ================= */
new Chart(document.getElementById('barRegion'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($regions) ?>,
        datasets: [{
            label: 'Nombre de ménages',
            data: <?= json_encode($nbParRegion) ?>,
            backgroundColor: '#2563eb',
            borderRadius: 6
        }]
    },
    options: {
        ...commonOptions,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

/* ================= PIE ELECTRICITE ================= */
new Chart(document.getElementById('pieElec'), {
    type: 'pie',
    data: {
        labels: ['Avec électricité', 'Sans électricité'],
        datasets: [{
            data: [<?= $avecElec ?>, <?= $sansElec ?>],
            backgroundColor: ['#10b981', '#ef4444']
        }]
    },
    options: commonOptions
});

/* ================= DOUGHNUT LOGEMENT ================= */
new Chart(document.getElementById('doughnutLogement'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($logements) ?>,
        datasets: [{
            data: <?= json_encode($nbLogements) ?>,
            backgroundColor: [
                '#3b82f6',
                '#8b5cf6',
                '#f59e0b',
                '#ef4444',
                '#14b8a6'
            ]
        }]
    },
    options: commonOptions
});

/* ================= LINE REVENU ================= */
new Chart(document.getElementById('lineRevenu'), {
    type: 'line',
    data: {
        labels: <?= json_encode($regions) ?>,
        datasets: [{
            label: 'Revenu moyen (FCFA)',
            data: <?= json_encode($revenuParRegion) ?>,
            borderColor: '#14b8a6',
            backgroundColor: 'rgba(20,184,166,0.1)',
            fill: true,
            tension: 0.3,
            pointRadius: 4
        }]
    },
    options: {
        ...commonOptions,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>
<?php include 'footer.php'; ?>