<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\ExportService;

class StatistiquesController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        
        $service = new ExportService();
        $stats = $service->getStatistiques();

        $this->render('statistiques/index', [
            'stats' => $stats,
            'page_title' => 'Statistiques'
        ]);
    }

    public function tauxOccupationAction(): void
    {
        $this->requireAuth();
        
        $service = new ExportService();
        $occupation = $service->getStatistiques()['taux_occupation_salles'];

        $this->json([
            'success' => true,
            'data' => $occupation
        ]);
    }

    public function chargesEnseignantsAction(): void
    {
        $this->requireAuth();
        
        $service = new ExportService();
        $charges = $service->getStatistiques()['charges_enseignants'];

        $this->json([
            'success' => true,
            'data' => $charges
        ]);
    }
}
