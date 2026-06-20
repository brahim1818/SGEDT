<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4"><?php echo isset($data) ? 'Modifier' : 'Ajouter'; ?> une classe</h1>
            
            <form method="POST" class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de la classe *</label>
                        <input type="text" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" 
                               id="nom" name="nom" placeholder="ex: 6A"
                               value="<?php echo htmlspecialchars($data['nom'] ?? $_POST['nom'] ?? ''); ?>" required>
                        <?php if (isset($errors['nom'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['nom'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="niveau" class="form-label">Niveau *</label>
                        <select class="form-select <?php echo isset($errors['niveau']) ? 'is-invalid' : ''; ?>" 
                                id="niveau" name="niveau" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="6ème" <?php echo ($data['niveau'] ?? '') === '6ème' ? 'selected' : ''; ?>>6ème</option>
                            <option value="5ème" <?php echo ($data['niveau'] ?? '') === '5ème' ? 'selected' : ''; ?>>5ème</option>
                            <option value="4ème" <?php echo ($data['niveau'] ?? '') === '4ème' ? 'selected' : ''; ?>>4ème</option>
                            <option value="3ème" <?php echo ($data['niveau'] ?? '') === '3ème' ? 'selected' : ''; ?>>3ème</option>
                        </select>
                        <?php if (isset($errors['niveau'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['niveau'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="effectif" class="form-label">Effectif (nombre d'élèves) *</label>
                        <input type="number" class="form-control <?php echo isset($errors['effectif']) ? 'is-invalid' : ''; ?>" 
                               id="effectif" name="effectif" min="1" max="60"
                               value="<?php echo htmlspecialchars($data['effectif'] ?? $_POST['effectif'] ?? ''); ?>" required>
                        <?php if (isset($errors['effectif'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['effectif'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?php echo isset($data) ? 'Modifier' : 'Créer'; ?>
                        </button>
                        <a href="/emploi/public/classe/index" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
