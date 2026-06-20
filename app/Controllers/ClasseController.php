<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Classe;

class ClasseController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        
        $classe = new Classe();
        $classes = $classe->getAll();

        $this->render('classes/index', [
            'classes' => $classes,
            'page_title' => 'Classes'
        ]);
    }

    public function createAction(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('nom')->required('niveau')->numeric('effectif');

            if ($validator->isValid()) {
                $classe = new Classe();
                $classe->create([
                    'nom' => $_POST['nom'],
                    'niveau' => $_POST['niveau'],
                    'effectif' => $_POST['effectif']
                ]);

                $this->setFlash('success', 'Classe créée avec succès');
                $this->redirect(\App\Core\Router::url('Classe', 'index'));
            }

            $this->render('classes/form', [
                'errors' => $validator->getErrors(),
                'page_title' => 'Ajouter une classe'
            ]);
        } else {
            $this->render('classes/form', [
                'page_title' => 'Ajouter une classe'
            ]);
        }
    }

    public function editAction(int $id): void
    {
        $this->requireAuth();
        
        $classe = new Classe();
        $data = $classe->getById($id);

        if (!$data) {
            http_response_code(404);
            die('Classe non trouvée');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('nom')->required('niveau')->numeric('effectif');

            if ($validator->isValid()) {
                $classe->update($id, [
                    'nom' => $_POST['nom'],
                    'niveau' => $_POST['niveau'],
                    'effectif' => $_POST['effectif']
                ]);

                $this->setFlash('success', 'Classe modifiée avec succès');
                $this->redirect(\App\Core\Router::url('Classe', 'index'));
            }

            $this->render('classes/form', [
                'data' => $data,
                'errors' => $validator->getErrors(),
                'page_title' => 'Modifier une classe'
            ]);
        } else {
            $this->render('classes/form', [
                'data' => $data,
                'page_title' => 'Modifier une classe'
            ]);
        }
    }

    public function deleteAction(int $id): void
    {
        $this->requireAuth();
        
        $classe = new Classe();
        $classe->delete($id);

        $this->setFlash('success', 'Classe supprimée avec succès');
        $this->redirect(\App\Core\Router::url('Classe', 'index'));
    }
}
