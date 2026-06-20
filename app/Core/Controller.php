<?php

namespace App\Core;

class Controller
{
    protected Database $db;
    protected array $data = [];

    public function __construct()
    {
        $this->db = new Database();
        $this->db->connect();
    }

    protected function render(string $view, array $data = []): void
    {
        $this->data = array_merge($this->data, $data);
        extract($this->data);

        $viewPath = __DIR__ . "/../Views/{$view}.php";
        
        if (!file_exists($viewPath)) {
            die("Vue {$view} non trouvée");
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layout.php';
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        if (!isset($_SESSION['flash'])) {
            $_SESSION['flash'] = [];
        }
        $_SESSION['flash'][] = [
            'type' => $type,
            'message' => $message
        ];
    }

    protected function getFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect(Router::url('Auth', 'login'));
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if ($_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die("Accès refusé");
        }
    }
}
