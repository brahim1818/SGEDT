<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0"><i class="bi bi-lock"></i> Connexion</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Identifiant</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                            <small class="text-muted">Démo: admin</small>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="text-muted">Démo: admin123</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Connexion</button>
                    </form>
                </div>
            </div>
            <div class="alert alert-info mt-3">
                <strong>Identifiants de démonstration</strong><br>
                Identifiant: <code>admin</code><br>
                Mot de passe: <code>admin123</code>
            </div>
        </div>
    </div>
</div>
