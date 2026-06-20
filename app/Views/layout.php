<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Emploi du temps'; ?> - SGET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/emploi/public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php if (isset($_SESSION['user'])): ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="/emploi/public/dashboard/index">
                <i class="bi bi-calendar-event"></i> SGET
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/emploi/public/dashboard/index">Tableau de bord</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarGestion" role="button" data-bs-toggle="dropdown">
                            Gestion
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarGestion">
                            <li><a class="dropdown-item" href="/emploi/public/enseignant/index">Enseignants</a></li>
                            <li><a class="dropdown-item" href="/emploi/public/classe/index">Classes</a></li>
                            <li><a class="dropdown-item" href="/emploi/public/matiere/index">Matières</a></li>
                            <li><a class="dropdown-item" href="/emploi/public/salle/index">Salles</a></li>
                            <li><a class="dropdown-item" href="/emploi/public/creneu/index">Créneaux</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarEmploi" role="button" data-bs-toggle="dropdown">
                            Emploi du temps
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarEmploi">
                            <li><a class="dropdown-item" href="/emploi/public/seance/index">Séances</a></li>
                            <li><a class="dropdown-item" href="/emploi/public/generation/index">Génération auto</a></li>
                            <li><a class="dropdown-item" href="/emploi/public/seance/conflits">Conflits</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/emploi/public/statistiques/index">Statistiques</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/emploi/public/auth/logout">Déconnexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <div class="<?php echo isset($_SESSION['user']) ? 'container-fluid' : ''; ?>">
        <?php
        $flash = $this->getFlash();
        foreach ($flash as $msg):
        ?>
        <div class="alert alert-<?php echo $msg['type'] === 'error' ? 'danger' : $msg['type']; ?> alert-dismissible fade show m-3" role="alert">
            <?php echo $msg['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endforeach; ?>

        <?php echo $content ?? ''; ?>
    </div>

    <footer class="bg-light py-4 mt-5">
        <div class="container text-center text-muted">
            <p>&copy; 2024 Système de Gestion des Emplois du Temps (SGET) - Tous droits réservés</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="/emploi/public/assets/js/main.js"></script>
</body>
</html>
