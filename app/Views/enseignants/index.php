<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="bi bi-person-lines-fill"></i> Enseignants</h1>
            <a href="/emploi/public/enseignant/create" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Ajouter un enseignant
            </a>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Spécialité</th>
                            <th>Disponibilité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enseignants as $ens): ?>
                        <tr>
                            <td><?php echo $ens['id']; ?></td>
                            <td><?php echo htmlspecialchars($ens['nom']); ?></td>
                            <td><?php echo htmlspecialchars($ens['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($ens['specialite']); ?></td>
                            <td><?php echo htmlspecialchars($ens['disponibilite']); ?></td>
                            <td>
                                <a href="/emploi/public/enseignant/edit/<?php echo $ens['id']; ?>" 
                                   class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="/emploi/public/enseignant/delete/<?php echo $ens['id']; ?>" 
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
