<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4"><?php echo isset($data) ? 'Modifier' : 'Ajouter'; ?> une séance</h1>
            
            <form method="POST" class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="classe_id" class="form-label">Classe *</label>
                        <select class="form-select <?php echo isset($errors['classe_id']) ? 'is-invalid' : ''; ?>" 
                                id="classe_id" name="classe_id" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($classes as $classe): ?>
                                <option value="<?php echo $classe['id']; ?>" 
                                    <?php echo ($data['classe_id'] ?? '') == $classe['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($classe['nom']); ?> (<?php echo $classe['niveau']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['classe_id'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['classe_id'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="enseignant_id" class="form-label">Enseignant *</label>
                        <select class="form-select <?php echo isset($errors['enseignant_id']) ? 'is-invalid' : ''; ?>" 
                                id="enseignant_id" name="enseignant_id" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($enseignants as $ens): ?>
                                <option value="<?php echo $ens['id']; ?>" 
                                    <?php echo ($data['enseignant_id'] ?? '') == $ens['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($ens['prenom'] . ' ' . $ens['nom']); ?> (<?php echo $ens['specialite']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['enseignant_id'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['enseignant_id'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="matiere_id" class="form-label">Matière *</label>
                        <select class="form-select <?php echo isset($errors['matiere_id']) ? 'is-invalid' : ''; ?>" 
                                id="matiere_id" name="matiere_id" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($matieres as $matiere): ?>
                                <option value="<?php echo $matiere['id']; ?>" 
                                    <?php echo ($data['matiere_id'] ?? '') == $matiere['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($matiere['nom']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['matiere_id'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['matiere_id'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="salle_id" class="form-label">Salle *</label>
                        <select class="form-select <?php echo isset($errors['salle_id']) ? 'is-invalid' : ''; ?>" 
                                id="salle_id" name="salle_id" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($salles as $salle): ?>
                                <option value="<?php echo $salle['id']; ?>" 
                                    <?php echo ($data['salle_id'] ?? '') == $salle['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($salle['nom']); ?> (<?php echo $salle['type']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['salle_id'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['salle_id'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="créneau_id" class="form-label">Créneau *</label>
                        <select class="form-select <?php echo isset($errors['créneau_id']) ? 'is-invalid' : ''; ?>" 
                                id="créneau_id" name="créneau_id" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($creneaux as $cr): ?>
                                <option value="<?php echo $cr['id']; ?>" 
                                    <?php echo ($data['créneau_id'] ?? '') == $cr['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cr['jour']); ?> <?php echo $cr['heure_debut']; ?>-<?php echo $cr['heure_fin']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['créneau_id'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['créneau_id'][0]; ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?php echo isset($data) ? 'Modifier' : 'Créer'; ?>
                        </button>
                        <a href="/emploi/public/seance/index" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
