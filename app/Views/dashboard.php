<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-person-lines-fill"></i> Enseignants</h5>
                    <p class="card-text display-6"><?php echo $stats['total_enseignants']; ?></p>
                    <a href="/emploi/public/enseignant/index" class="btn btn-light btn-sm">Gérer</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-buildings"></i> Classes</h5>
                    <p class="card-text display-6"><?php echo $stats['total_classes']; ?></p>
                    <a href="/emploi/public/classe/index" class="btn btn-light btn-sm">Gérer</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-door-closed"></i> Salles</h5>
                    <p class="card-text display-6"><?php echo $stats['total_salles']; ?></p>
                    <a href="/emploi/public/salle/index" class="btn btn-light btn-sm">Gérer</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-book"></i> Matières</h5>
                    <p class="card-text display-6"><?php echo $stats['total_matieres']; ?></p>
                    <a href="/emploi/public/matiere/index" class="btn btn-light btn-sm">Gérer</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0"><i class="bi bi-calendar-event"></i> Séances</h5>
                </div>
                <div class="card-body">
                    <p class="display-6"><?php echo $stats['total_seances']; ?></p>
                    <a href="/emploi/public/seance/index" class="btn btn-primary">Consulter</a>
                    <a href="/emploi/public/seance/conflits" class="btn btn-warning">Conflits</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0"><i class="bi bi-clock"></i> Créneaux</h5>
                </div>
                <div class="card-body">
                    <p class="display-6"><?php echo $stats['total_creneaux']; ?></p>
                    <a href="/emploi/public/creneu/index" class="btn btn-success">Consulter</a>
                    <a href="/emploi/public/generation/index" class="btn btn-info">Générer EDT</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0"><i class="bi bi-graph-up"></i> Occupation des salles</h5>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 300px;">
                        <canvas id="occupationChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('occupationChart');
    if (ctx) {
        const data = <?php echo json_encode(array_map(fn($s) => [
            'label' => $s['nom'] ?? '',
            'taux' => $s['taux'] ?? 0
        ], $stats['taux_occupation_salles'])); ?>;
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(d => d.label),
                datasets: [{
                    label: 'Taux d\'occupation (%)',
                    data: data.map(d => d.taux),
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    }
});
</script>
