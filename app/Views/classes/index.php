<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="bi bi-buildings"></i> Classes</h1>
            <a href="/emploi/public/classe/create" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Ajouter une classe
            </a>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Niveau</th>
                            <th>Effectif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $cls): ?>
                        <tr>
                            <td><?php echo $cls['id']; ?></td>
                            <td><?php echo htmlspecialchars($cls['nom']); ?></td>
                            <td><?php echo htmlspecialchars($cls['niveau']); ?></td>
                            <td><?php echo $cls['effectif']; ?> élèves</td>
                            <td>
                                <a href="/emploi/public/classe/edit/<?php echo $cls['id']; ?>" 
                                   class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="/emploi/public/classe/delete/<?php echo $cls['id']; ?>" 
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
