<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4"><?php echo isset($data) ? 'Modifier' : 'Ajouter'; ?> un créneau</h1>
            
            <form method="POST" class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="jour" class="form-label">Jour *</label>
                        <select class="form-select <?php echo isset($errors['jour']) ? 'is-invalid' : ''; ?>" 
                                id="jour" name="jour" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($jours as $jour): ?>
                                <option value="<?php echo $jour; ?>" <?php echo ($data['jour'] ?? '') === $jour ? 'selected' : ''; ?>>
                                    <?php echo $jour; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['jour'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['jour'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="heure_debut" class="form-label">Heure début (HH:MM) *</label>
                        <input type="time" class="form-control <?php echo isset($errors['heure_debut']) ? 'is-invalid' : ''; ?>" 
                               id="heure_debut" name="heure_debut" 
                               value="<?php echo htmlspecialchars($data['heure_debut'] ?? $_POST['heure_debut'] ?? ''); ?>" required>
                        <?php if (isset($errors['heure_debut'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['heure_debut'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="heure_fin" class="form-label">Heure fin (HH:MM) *</label>
                        <input type="time" class="form-control <?php echo isset($errors['heure_fin']) ? 'is-invalid' : ''; ?>" 
                               id="heure_fin" name="heure_fin" 
                               value="<?php echo htmlspecialchars($data['heure_fin'] ?? $_POST['heure_fin'] ?? ''); ?>" required>
                        <?php if (isset($errors['heure_fin'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['heure_fin'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?php echo isset($data) ? 'Modifier' : 'Créer'; ?>
                        </button>
                        <a href="/emploi/public/creneu/index" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
