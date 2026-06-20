<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="bi bi-door-closed"></i> Salles</h1>
            <a href="/emploi/public/salle/create" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Ajouter une salle
            </a>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Capacité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($salles as $salle): ?>
                        <tr>
                            <td><?php echo $salle['id']; ?></td>
                            <td><?php echo htmlspecialchars($salle['nom']); ?></td>
                            <td><?php echo htmlspecialchars($salle['type']); ?></td>
                            <td><?php echo $salle['capacite']; ?> places</td>
                            <td>
                                <a href="/emploi/public/salle/edit/<?php echo $salle['id']; ?>" 
                                   class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="/emploi/public/salle/delete/<?php echo $salle['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Êtes-vous sûr?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
