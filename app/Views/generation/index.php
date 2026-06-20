<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4"><i class="bi bi-robot"></i> Génération automatique</h1>
            
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">Générer l'emploi du temps</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        La génération automatique créera les séances en respectant :
                    </p>
                    <ul>
                        <li>Le volume horaire de chaque matière</li>
                        <li>La disponibilité des enseignants</li>
                        <li>La disponibilité des salles</li>
                        <li>La disponibilité des classes</li>
                        <li>Le maximum de 3-4 heures consécutives par enseignant</li>
                    </ul>

                    <button type="button" class="btn btn-success btn-lg" id="genererBtn">
                        <i class="bi bi-play"></i> Générer maintenant
                    </button>
                </div>
            </div>

            <div id="resultat" class="mt-4"></div>
        </div>
    </div>
</div>

<script>
document.getElementById('genererBtn').addEventListener('click', async function() {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Génération en cours...';

    try {
        const response = await fetch('/emploi/public/generation/generer', {
            method: 'POST'
        });
        
        const data = await response.json();
        
        let html = '<div class="card';
        if (data.success) {
            html += ' border-success">';
            html += '<div class="card-header bg-success text-white">';
            html += '<h5 class="mb-0">Génération réussie !</h5>';
        } else {
            html += ' border-warning">';
            html += '<div class="card-header bg-warning text-white">';
            html += '<h5 class="mb-0">Génération partielle</h5>';
        }
        
        html += '</div><div class="card-body">';
        html += '<p><strong>Séances créées :</strong> ' + data.seances_creees + '</p>';
        
        if (data.erreurs && data.erreurs.length > 0) {
            html += '<div class="alert alert-danger">';
            html += '<strong>Erreurs :</strong><ul>';
            data.erreurs.forEach(err => {
                html += '<li>' + err + '</li>';
            });
            html += '</ul></div>';
        }
        
        html += '<a href="/emploi/public/seance/index" class="btn btn-primary">Voir les séances</a>';
        html += '<a href="/emploi/public/seance/conflits" class="btn btn-warning">Vérifier les conflits</a>';
        html += '</div></div>';
        
        document.getElementById('resultat').innerHTML = html;
    } catch (error) {
        document.getElementById('resultat').innerHTML = '<div class="alert alert-danger">Erreur : ' + error.message + '</div>';
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-play"></i> Générer maintenant';
    }
});
</script>
