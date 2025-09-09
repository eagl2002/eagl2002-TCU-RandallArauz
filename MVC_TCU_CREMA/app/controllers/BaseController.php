<?php
declare(strict_types=1);

namespace Controllers;

abstract class BaseController
{
    protected \PDO $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** Renderiza una vista .html/.php dentro del layout común */
    protected function render(
        string $viewFile,
        array  $vars      = [],
        string $title     = 'Site',
        string $bgVideoId = '8PkBlO5JB3s'
    ): void {
        extract($vars, EXTR_SKIP);

        // Variables que usa layout.php
        $title     = $title;
        $bgVideoId = $bgVideoId;
        $viewFile  = $viewFile; // ruta absoluta a la vista

        require __DIR__ . '/../views/layout.php';
    }

    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    protected function readJsonBody(): array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || $raw === '') return [];
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }
}
