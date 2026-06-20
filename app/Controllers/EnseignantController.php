<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Enseignant;

class EnseignantController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        
        $enseignant = new Enseignant();
        $enseignants = $enseignant->getAll();

        $this->render('enseignants/index', [
            'enseignants' => $enseignants,
            'page_title' => 'Enseignants'
        ]);
    }

    public function createAction(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('nom')->required('prenom')->required('specialite');

            if ($validator->isValid()) {
                $enseignant = new Enseignant();
                $id = $enseignant->create([
                    'nom' => $_POST['nom'],
                    'prenom' => $_POST['prenom'],
                    'specialite' => $_POST['specialite'],
                    'disponibilite' => $_POST['disponibilite'] ?? 'Plein temps'
                ]);

                $this->setFlash('success', 'Enseignant créé avec succès');
                $this->redirect(\App\Core\Router::url('Enseignant', 'index'));
            }

            $this->render('enseignants/form', [
                'errors' => $validator->getErrors(),
                'page_title' => 'Ajouter un enseignant'
            ]);
        } else {
            $this->render('enseignants/form', [
                'page_title' => 'Ajouter un enseignant'
            ]);
        }
    }

    public function editAction(int $id): void
    {
        $this->requireAuth();
        
        $enseignant = new Enseignant();
        $data = $enseignant->getById($id);

        if (!$data) {
            http_response_code(404);
            die('Enseignant non trouvé');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('nom')->required('prenom')->required('specialite');

            if ($validator->isValid()) {
                $enseignant->update($id, [
                    'nom' => $_POST['nom'],
                    'prenom' => $_POST['prenom'],
                    'specialite' => $_POST['specialite'],
                    'disponibilite' => $_POST['disponibilite'] ?? 'Plein temps'
                ]);

                $this->setFlash('success', 'Enseignant modifié avec succès');
                $this->redirect(\App\Core\Router::url('Enseignant', 'index'));
            }

            $this->render('enseignants/form', [
                'data' => $data,
                'errors' => $validator->getErrors(),
                'page_title' => 'Modifier un enseignant'
            ]);
        } else {
            $this->render('enseignants/form', [
                'data' => $data,
                'page_title' => 'Modifier un enseignant'
            ]);
        }
    }

    public function deleteAction(int $id): void
    {
        $this->requireAuth();
        
        $enseignant = new Enseignant();
        $enseignant->delete($id);

        $this->setFlash('success', 'Enseignant supprimé avec succès');
        $this->redirect(\App\Core\Router::url('Enseignant', 'index'));
    }

    public function searchAction(): void
    {
        $this->requireAuth();
        
        $query = $_GET['q'] ?? '';
        $enseignant = new Enseignant();
        $resultats = $enseignant->search('nom', $query);

        $this->json([
            'success' => true,
            'data' => $resultats
        ]);
    }
}
