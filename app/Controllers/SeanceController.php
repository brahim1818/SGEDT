<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Seance;
use App\Models\Classe;
use App\Models\Enseignant;
use App\Models\Matiere;
use App\Models\Salle;
use App\Models\Créneau;
use App\Services\DetecteurConflits;
use App\Services\ExportService;

class SeanceController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        
        $sql = "SELECT s.*, c.niveau as classe, e.nom, e.prenom, m.nom as matiere, 
                       sa.nom as salle, cr.jour, cr.heure_debut
                FROM seances s
                JOIN classes c ON s.classe_id = c.id
                JOIN enseignants e ON s.enseignant_id = e.id
                JOIN matieres m ON s.matiere_id = m.id
                JOIN salles sa ON s.salle_id = sa.id
                JOIN creneaux cr ON s.créneau_id = cr.id
                ORDER BY cr.jour, cr.heure_debut";
        
        $seances = $this->db->fetchAll($sql);

        $this->render('seances/index', [
            'seances' => $seances,
            'page_title' => 'Séances'
        ]);
    }

    public function createAction(): void
    {
        $this->requireAuth();

        $classe_model = new Classe();
        $enseignant_model = new Enseignant();
        $matiere_model = new Matiere();
        $salle_model = new Salle();
        $creneau_model = new Créneau();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('classe_id')->required('enseignant_id')
                     ->required('matiere_id')->required('salle_id')->required('créneau_id');

            if ($validator->isValid()) {
                $seance = new Seance([
                    'classe_id' => $_POST['classe_id'],
                    'enseignant_id' => $_POST['enseignant_id'],
                    'matiere_id' => $_POST['matiere_id'],
                    'salle_id' => $_POST['salle_id'],
                    'créneau_id' => $_POST['créneau_id'],
                    'statut' => 'planifiée'
                ]);

                if ($seance->valider()) {
                    $seance->create($seance->toArray());
                    $this->setFlash('success', 'Séance créée avec succès');
                    $this->redirect(\App\Core\Router::url('Seance', 'index'));
                } else {
                    $this->setFlash('error', 'Conflit détecté. Séance non créée.');
                }
            }

            $this->render('seances/form', [
                'classes' => $classe_model->getAll(),
                'enseignants' => $enseignant_model->getAll(),
                'matieres' => $matiere_model->getAll(),
                'salles' => $salle_model->getAll(),
                'creneaux' => $creneau_model->getAll(),
                'errors' => $validator->getErrors(),
                'page_title' => 'Ajouter une séance'
            ]);
        } else {
            $this->render('seances/form', [
                'classes' => $classe_model->getAll(),
                'enseignants' => $enseignant_model->getAll(),
                'matieres' => $matiere_model->getAll(),
                'salles' => $salle_model->getAll(),
                'creneaux' => $creneau_model->getAll(),
                'page_title' => 'Ajouter une séance'
            ]);
        }
    }

    public function editAction(int $id): void
    {
        $this->requireAuth();
        
        $seance = new Seance();
        $data = $seance->getById($id);

        if (!$data) {
            http_response_code(404);
            die('Séance non trouvée');
        }

        $classe_model = new Classe();
        $enseignant_model = new Enseignant();
        $matiere_model = new Matiere();
        $salle_model = new Salle();
        $creneau_model = new Créneau();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('classe_id')->required('enseignant_id')
                     ->required('matiere_id')->required('salle_id')->required('créneau_id');

            if ($validator->isValid()) {
                $seance->update($id, [
                    'classe_id' => $_POST['classe_id'],
                    'enseignant_id' => $_POST['enseignant_id'],
                    'matiere_id' => $_POST['matiere_id'],
                    'salle_id' => $_POST['salle_id'],
                    'créneau_id' => $_POST['créneau_id']
                ]);

                $this->setFlash('success', 'Séance modifiée avec succès');
                $this->redirect(\App\Core\Router::url('Seance', 'index'));
            }

            $this->render('seances/form', [
                'data' => $data,
                'classes' => $classe_model->getAll(),
                'enseignants' => $enseignant_model->getAll(),
                'matieres' => $matiere_model->getAll(),
                'salles' => $salle_model->getAll(),
                'creneaux' => $creneau_model->getAll(),
                'errors' => $validator->getErrors(),
                'page_title' => 'Modifier une séance'
            ]);
        } else {
            $this->render('seances/form', [
                'data' => $data,
                'classes' => $classe_model->getAll(),
                'enseignants' => $enseignant_model->getAll(),
                'matieres' => $matiere_model->getAll(),
                'salles' => $salle_model->getAll(),
                'creneaux' => $creneau_model->getAll(),
                'page_title' => 'Modifier une séance'
            ]);
        }
    }

    public function deleteAction(int $id): void
    {
        $this->requireAuth();
        
        $seance = new Seance();
        $seance->delete($id);

        $this->setFlash('success', 'Séance supprimée avec succès');
        $this->redirect(\App\Core\Router::url('Seance', 'index'));
    }

    public function conflitsAction(): void
    {
        $this->requireAuth();
        
        $detecteur = new DetecteurConflits();
        $conflits = $detecteur->detecterTous();

        $this->render('seances/conflits', [
            'conflits' => $conflits,
            'nombre_conflits' => count($conflits),
            'page_title' => 'Détection des conflits'
        ]);
    }

    public function exportAction(string $format = 'csv'): void
    {
        $this->requireAuth();
        
        $service = new ExportService();
        $content = $service->exportCSV('seances');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="seances.csv"');
        echo $content;
        exit;
    }
}
