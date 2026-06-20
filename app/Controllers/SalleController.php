<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Salle;

class SalleController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        
        $salle = new Salle();
        $salles = $salle->getAll();

        $this->render('salles/index', [
            'salles' => $salles,
            'page_title' => 'Salles'
        ]);
    }

    public function createAction(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('nom')->required('type')->numeric('capacite');

            if ($validator->isValid()) {
                $salle = new Salle();
                $salle->create([
                    'nom' => $_POST['nom'],
                    'type' => $_POST['type'],
                    'capacite' => $_POST['capacite']
                ]);

                $this->setFlash('success', 'Salle créée avec succès');
                $this->redirect(\App\Core\Router::url('Salle', 'index'));
            }

            $this->render('salles/form', [
                'errors' => $validator->getErrors(),
                'page_title' => 'Ajouter une salle'
            ]);
        } else {
            $this->render('salles/form', [
                'page_title' => 'Ajouter une salle'
            ]);
        }
    }

    public function editAction(int $id): void
    {
        $this->requireAuth();
        
        $salle = new Salle();
        $data = $salle->getById($id);

        if (!$data) {
            http_response_code(404);
            die('Salle non trouvée');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('nom')->required('type')->numeric('capacite');

            if ($validator->isValid()) {
                $salle->update($id, [
                    'nom' => $_POST['nom'],
                    'type' => $_POST['type'],
                    'capacite' => $_POST['capacite']
                ]);

                $this->setFlash('success', 'Salle modifiée avec succès');
                $this->redirect(\App\Core\Router::url('Salle', 'index'));
            }

            $this->render('salles/form', [
                'data' => $data,
                'errors' => $validator->getErrors(),
                'page_title' => 'Modifier une salle'
            ]);
        } else {
            $this->render('salles/form', [
                'data' => $data,
                'page_title' => 'Modifier une salle'
            ]);
        }
    }

    public function deleteAction(int $id): void
    {
        $this->requireAuth();
        
        $salle = new Salle();
        $salle->delete($id);

        $this->setFlash('success', 'Salle supprimée avec succès');
        $this->redirect(\App\Core\Router::url('Salle', 'index'));
    }
}
