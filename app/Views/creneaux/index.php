<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="bi bi-clock"></i> Créneaux horaires</h1>
            <a href="/emploi/public/creneu/create" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Ajouter un créneau
            </a>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Jour</th>
                            <th>Heure début</th>
                            <th>Heure fin</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($creneaux as $cr): ?>
                        <tr>
                            <td><?php echo $cr['id']; ?></td>
                            <td><?php echo htmlspecialchars($cr['jour']); ?></td>
                            <td><?php echo $cr['heure_debut']; ?></td>
                            <td><?php echo $cr['heure_fin']; ?></td>
                            <td>
                                <a href="/emploi/public/creneu/edit/<?php echo $cr['id']; ?>" 
                                   class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="/emploi/public/creneu/delete/<?php echo $cr['id']; ?>" 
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
