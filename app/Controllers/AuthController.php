<?php

namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller
{
    public function loginAction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            // Authentification simple pour la démo
            if ($username === 'admin' && $password === 'admin123') {
                $_SESSION['user'] = [
                    'id' => 1,
                    'username' => 'admin',
                    'role' => 'admin'
                ];
                
                $this->setFlash('success', 'Connexion réussie');
                $this->redirect(\App\Core\Router::url('Dashboard', 'index'));
            } else {
                $this->setFlash('error', 'Identifiants invalides');
            }
        }

        $this->render('auth/login', [
            'page_title' => 'Connexion'
        ]);
    }

    public function logoutAction(): void
    {
        session_destroy();
        $this->redirect(\App\Core\Router::url('Auth', 'login'));
    }
}
