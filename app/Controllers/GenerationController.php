<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\GenerateurEmploi;

class GenerationController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        $this->render('generation/index', [
            'page_title' => 'Génération automatique'
        ]);
    }

    public function genererAction(): void
    {
        $this->requireAuth();
        
        $generateur = new GenerateurEmploi();
        $resultat = $generateur->generer();

        if ($resultat['success']) {
            $this->setFlash('success', 
                "Génération réussie ! {$resultat['seances_creees']} séances créées.");
        } else {
            $msg = "Génération terminée avec {$resultat['seances_creees']} séances. ";
            $msg .= count($resultat['erreurs']) . " erreurs détectées.";
            $this->setFlash('warning', $msg);
        }

        $this->json([
            'success' => $resultat['success'],
            'seances_creees' => $resultat['seances_creees'],
            'erreurs' => $resultat['erreurs'],
            'conflits' => $resultat['conflits']
        ]);
    }
}
