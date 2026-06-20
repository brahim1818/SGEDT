<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="bi bi-exclamation-triangle"></i> Détection des conflits</h1>
            
            <?php if ($nombre_conflits === 0): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> Aucun conflit détecté ! L'emploi du temps est valide.
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> <?php echo $nombre_conflits; ?> conflit(s) détecté(s)
                </div>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Séances affectées</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($conflits as $conflit): ?>
                            <tr class="table-danger">
                                <td><span class="badge bg-danger"><?php echo htmlspecialchars($conflit['type']); ?></span></td>
                                <td><?php echo htmlspecialchars($conflit['description']); ?></td>
                                <td>
                                    <?php if (isset($conflit['seances'])): ?>
                                        <?php echo implode(', ', $conflit['seances']); ?>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <a href="/emploi/public/seance/index" class="btn btn-primary mt-3">
                <i class="bi bi-arrow-left"></i> Retour aux séances
            </a>
        </div>
    </div>
</div>
