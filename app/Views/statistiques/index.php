<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="bi bi-graph-up"></i> Statistiques</h1>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <h5 class="card-title">Taux d'occupation</h5>
                            <p class="display-6">
                                <?php 
                                $total = array_sum(array_map(fn($s) => $s['taux'] ?? 0, $stats['taux_occupation_salles']));
                                $count = count($stats['taux_occupation_salles']);
                                echo round($total / max($count, 1), 1) . '%'; 
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-success">
                        <div class="card-body text-center">
                            <h5 class="card-title">Salles occupées</h5>
                            <p class="display-6"><?php echo count(array_filter($stats['taux_occupation_salles'], fn($s) => $s['taux'] > 0)); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-info">
                        <div class="card-body text-center">
                            <h5 class="card-title">Moyenne heures/enseignant</h5>
                            <p class="display-6">
                                <?php 
                                $total_heures = array_sum(array_map(fn($c) => $c['heures'] ?? 0, $stats['charges_enseignants']));
                                $count = count($stats['charges_enseignants']);
                                echo round($total_heures / max($count, 1), 1) . 'h'; 
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">Occupation par salle</h5>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 300px;">
                                <canvas id="sallesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">Charge des enseignants</h5>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 300px;">
                                <canvas id="enseignantsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique salles
    const sallesCtx = document.getElementById('sallesChart');
    const sallesData = <?php echo json_encode(array_map(fn($s) => [
        'nom' => $s['nom'] ?? '',
        'taux' => $s['taux'] ?? 0
    ], $stats['taux_occupation_salles'])); ?>;
    
    new Chart(sallesCtx, {
        type: 'doughnut',
        data: {
            labels: sallesData.map(d => d.nom),
            datasets: [{
                data: sallesData.map(d => d.taux),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)'
                ]
            }]
        }
    });

    // Graphique enseignants
    const ensCtx = document.getElementById('enseignantsChart');
    const ensData = <?php echo json_encode(array_map(fn($e) => [
        'nom' => trim(($e['prenom'] ?? '') . ' ' . ($e['nom'] ?? '')),
        'heures' => $e['heures'] ?? 0
    ], $stats['charges_enseignants'])); ?>;

    new Chart(ensCtx, {
        type: 'bar',
        data: {
            labels: ensData.map(d => d.nom),
            datasets: [{
                label: 'Heures',
                data: ensData.map(d => d.heures),
                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>
