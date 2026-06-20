<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Créneau;

class CreneuController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAuth();
        
        $creneau = new Créneau();
        $creneaux = $creneau->getAll();

        $this->render('creneaux/index', [
            'creneaux' => $creneaux,
            'page_title' => 'Créneaux'
        ]);
    }

    public function createAction(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('jour')->required('heure_debut')->required('heure_fin');

            if ($validator->isValid()) {
                $creneau = new Créneau();
                $creneau->create([
                    'jour' => $_POST['jour'],
                    'heure_debut' => $_POST['heure_debut'],
                    'heure_fin' => $_POST['heure_fin']
                ]);

                $this->setFlash('success', 'Créneau créé avec succès');
                $this->redirect(\App\Core\Router::url('Creneu', 'index'));
            }

            $this->render('creneaux/form', [
                'errors' => $validator->getErrors(),
                'jours' => ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                'page_title' => 'Ajouter un créneau'
            ]);
        } else {
            $this->render('creneaux/form', [
                'jours' => ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                'page_title' => 'Ajouter un créneau'
            ]);
        }
    }

    public function editAction(int $id): void
    {
        $this->requireAuth();
        
        $creneau = new Créneau();
        $data = $creneau->getById($id);

        if (!$data) {
            http_response_code(404);
            die('Créneau non trouvé');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator();
            $validator->required('jour')->required('heure_debut')->required('heure_fin');

            if ($validator->isValid()) {
                $creneau->update($id, [
                    'jour' => $_POST['jour'],
                    'heure_debut' => $_POST['heure_debut'],
                    'heure_fin' => $_POST['heure_fin']
                ]);

                $this->setFlash('success', 'Créneau modifié avec succès');
                $this->redirect(\App\Core\Router::url('Creneu', 'index'));
            }

            $this->render('creneaux/form', [
                'data' => $data,
                'errors' => $validator->getErrors(),
                'jours' => ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                'page_title' => 'Modifier un créneau'
            ]);
        } else {
            $this->render('creneaux/form', [
                'data' => $data,
                'jours' => ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                'page_title' => 'Modifier un créneau'
            ]);
        }
    }

    public function deleteAction(int $id): void
    {
        $this->requireAuth();
        
        $creneau = new Créneau();
        $creneau->delete($id);

        $this->setFlash('success', 'Créneau supprimé avec succès');
        $this->redirect(\App\Core\Router::url('Creneu', 'index'));
    }
}
