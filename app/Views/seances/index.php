<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="bi bi-calendar-event"></i> Séances</h1>
            <a href="/emploi/public/seance/create" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Ajouter une séance
            </a>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Classe</th>
                            <th>Enseignant</th>
                            <th>Matière</th>
                            <th>Salle</th>
                            <th>Jour</th>
                            <th>Heure</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($seances as $seance): ?>
                        <tr>
                            <td><?php echo $seance['id']; ?></td>
                            <td><?php echo htmlspecialchars($seance['classe']); ?></td>
                            <td><?php echo htmlspecialchars($seance['nom'] . ' ' . $seance['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($seance['matiere']); ?></td>
                            <td><?php echo htmlspecialchars($seance['salle']); ?></td>
                            <td><?php echo htmlspecialchars($seance['jour']); ?></td>
                            <td><?php echo $seance['heure_debut']; ?></td>
                            <td><span class="badge bg-success"><?php echo htmlspecialchars($seance['statut']); ?></span></td>
                            <td>
                                <a href="/emploi/public/seance/edit/<?php echo $seance['id']; ?>" 
                                   class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="/emploi/public/seance/delete/<?php echo $seance['id']; ?>" 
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
