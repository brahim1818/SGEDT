<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4"><?php echo isset($data) ? 'Modifier' : 'Ajouter'; ?> une salle</h1>
            
            <form method="POST" class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de la salle *</label>
                        <input type="text" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" 
                               id="nom" name="nom" placeholder="ex: Salle 101"
                               value="<?php echo htmlspecialchars($data['nom'] ?? $_POST['nom'] ?? ''); ?>" required>
                        <?php if (isset($errors['nom'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['nom'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Type de salle *</label>
                        <select class="form-select <?php echo isset($errors['type']) ? 'is-invalid' : ''; ?>" 
                                id="type" name="type" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="Cours standard" <?php echo ($data['type'] ?? '') === 'Cours standard' ? 'selected' : ''; ?>>Cours standard</option>
                            <option value="Laboratoire" <?php echo ($data['type'] ?? '') === 'Laboratoire' ? 'selected' : ''; ?>>Laboratoire</option>
                            <option value="Informatique" <?php echo ($data['type'] ?? '') === 'Informatique' ? 'selected' : ''; ?>>Informatique</option>
                            <option value="Éducation Physique" <?php echo ($data['type'] ?? '') === 'Éducation Physique' ? 'selected' : ''; ?>>Éducation Physique</option>
                            <option value="Arts plastiques" <?php echo ($data['type'] ?? '') === 'Arts plastiques' ? 'selected' : ''; ?>>Arts plastiques</option>
                        </select>
                        <?php if (isset($errors['type'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['type'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="capacite" class="form-label">Capacité (places) *</label>
                        <input type="number" class="form-control <?php echo isset($errors['capacite']) ? 'is-invalid' : ''; ?>" 
                               id="capacite" name="capacite" min="1" max="200"
                               value="<?php echo htmlspecialchars($data['capacite'] ?? $_POST['capacite'] ?? ''); ?>" required>
                        <?php if (isset($errors['capacite'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['capacite'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?php echo isset($data) ? 'Modifier' : 'Créer'; ?>
                        </button>
                        <a href="/emploi/public/salle/index" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
