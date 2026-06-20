<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4"><?php echo isset($data) ? 'Modifier' : 'Ajouter'; ?> une matière</h1>
            
            <form method="POST" class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de la matière *</label>
                        <input type="text" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" 
                               id="nom" name="nom" placeholder="ex: Mathématiques"
                               value="<?php echo htmlspecialchars($data['nom'] ?? $_POST['nom'] ?? ''); ?>" required>
                        <?php if (isset($errors['nom'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['nom'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="volume_horaire" class="form-label">Volume horaire (heures/semaine) *</label>
                        <input type="number" class="form-control <?php echo isset($errors['volume_horaire']) ? 'is-invalid' : ''; ?>" 
                               id="volume_horaire" name="volume_horaire" min="1" max="20"
                               value="<?php echo htmlspecialchars($data['volume_horaire'] ?? $_POST['volume_horaire'] ?? ''); ?>" required>
                        <?php if (isset($errors['volume_horaire'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['volume_horaire'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?php echo isset($data) ? 'Modifier' : 'Créer'; ?>
                        </button>
                        <a href="/emploi/public/matiere/index" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
