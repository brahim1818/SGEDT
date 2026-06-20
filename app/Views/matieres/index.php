<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="bi bi-book"></i> Matières</h1>
            <a href="/emploi/public/matiere/create" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Ajouter une matière
            </a>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Volume horaire (h/semaine)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matieres as $mat): ?>
                        <tr>
                            <td><?php echo $mat['id']; ?></td>
                            <td><?php echo htmlspecialchars($mat['nom']); ?></td>
                            <td><?php echo $mat['volume_horaire']; ?> h</td>
                            <td>
                                <a href="/emploi/public/matiere/edit/<?php echo $mat['id']; ?>" 
                                   class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="/emploi/public/matiere/delete/<?php echo $mat['id']; ?>" 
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
