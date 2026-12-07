<?php
abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'front'): void
    {
        extract($data);
        require "../app/Views/layouts/{$layout}_header.php";
        require "../app/Views/{$view}.php";
        require "../app/Views/layouts/{$layout}_footer.php";
    }

    protected function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }

    protected function requireAdmin(): void
    {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            $this->redirect('index.php?controller=auth&action=login&msg=admin_required');
        }
    }

    protected function requireClient(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('index.php?controller=auth&action=login&msg=login_required');
        }
    }
}
