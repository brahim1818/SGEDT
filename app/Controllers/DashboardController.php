<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\ExportService;

class DashboardController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        
        $exportService = new ExportService();
        $stats = $exportService->getStatistiques();

        $this->render('dashboard', [
            'stats' => $stats,
            'page_title' => 'Tableau de bord'
        ]);
    }
}
