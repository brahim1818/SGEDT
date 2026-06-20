<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Matiere;

class MatiereController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        
        $matiere = new Matiere();
        $matieres = $matiere->getAll();

        $this->render('matieres/index', [
            'matieres' => $matieres,
            'page_title' => 'Matières'
        ]);
    }

    public function createAction(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('nom')->numeric('volume_horaire');

            if ($validator->isValid()) {
                $matiere = new Matiere();
                $matiere->create([
                    'nom' => $_POST['nom'],
                    'volume_horaire' => $_POST['volume_horaire']
                ]);

                $this->setFlash('success', 'Matière créée avec succès');
                $this->redirect(\App\Core\Router::url('Matiere', 'index'));
            }

            $this->render('matieres/form', [
                'errors' => $validator->getErrors(),
                'page_title' => 'Ajouter une matière'
            ]);
        } else {
            $this->render('matieres/form', [
                'page_title' => 'Ajouter une matière'
            ]);
        }
    }

    public function editAction(int $id): void
    {
        $this->requireAuth();
        
        $matiere = new Matiere();
        $data = $matiere->getById($id);

        if (!$data) {
            http_response_code(404);
            die('Matière non trouvée');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('nom')->numeric('volume_horaire');

            if ($validator->isValid()) {
                $matiere->update($id, [
                    'nom' => $_POST['nom'],
                    'volume_horaire' => $_POST['volume_horaire']
                ]);

                $this->setFlash('success', 'Matière modifiée avec succès');
                $this->redirect(\App\Core\Router::url('Matiere', 'index'));
            }

            $this->render('matieres/form', [
                'data' => $data,
                'errors' => $validator->getErrors(),
                'page_title' => 'Modifier une matière'
            ]);
        } else {
            $this->render('matieres/form', [
                'data' => $data,
                'page_title' => 'Modifier une matière'
            ]);
        }
    }

    public function deleteAction(int $id): void
    {
        $this->requireAuth();
        
        $matiere = new Matiere();
        $matiere->delete($id);

        $this->setFlash('success', 'Matière supprimée avec succès');
        $this->redirect(\App\Core\Router::url('Matiere', 'index'));
    }
}
