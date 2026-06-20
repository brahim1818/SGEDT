<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4"><?php echo isset($data) ? 'Modifier' : 'Ajouter'; ?> un enseignant</h1>
            
            <form method="POST" class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom *</label>
                        <input type="text" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" 
                               id="nom" name="nom" 
                               value="<?php echo htmlspecialchars($data['nom'] ?? $_POST['nom'] ?? ''); ?>" required>
                        <?php if (isset($errors['nom'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['nom'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom *</label>
                        <input type="text" class="form-control <?php echo isset($errors['prenom']) ? 'is-invalid' : ''; ?>" 
                               id="prenom" name="prenom" 
                               value="<?php echo htmlspecialchars($data['prenom'] ?? $_POST['prenom'] ?? ''); ?>" required>
                        <?php if (isset($errors['prenom'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['prenom'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="specialite" class="form-label">Spécialité *</label>
                        <input type="text" class="form-control <?php echo isset($errors['specialite']) ? 'is-invalid' : ''; ?>" 
                               id="specialite" name="specialite" 
                               value="<?php echo htmlspecialchars($data['specialite'] ?? $_POST['specialite'] ?? ''); ?>" required>
                        <?php if (isset($errors['specialite'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['specialite'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="disponibilite" class="form-label">Disponibilité</label>
                        <select class="form-select" id="disponibilite" name="disponibilite">
                            <option value="Plein temps" <?php echo ($data['disponibilite'] ?? 'Plein temps') === 'Plein temps' ? 'selected' : ''; ?>>Plein temps</option>
                            <option value="Mi-temps" <?php echo ($data['disponibilite'] ?? '') === 'Mi-temps' ? 'selected' : ''; ?>>Mi-temps</option>
                            <option value="Vacataire" <?php echo ($data['disponibilite'] ?? '') === 'Vacataire' ? 'selected' : ''; ?>>Vacataire</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?php echo isset($data) ? 'Modifier' : 'Créer'; ?>
                        </button>
                        <a href="/emploi/public/enseignant/index" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
