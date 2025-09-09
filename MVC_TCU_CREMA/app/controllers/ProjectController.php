<?php
declare(strict_types=1);

namespace Controllers;

use Models\ProjectModel;

final class ProjectController extends BaseController
{
    public function index(): void
    {
        $this->render(
            __DIR__ . '/../views/projects.html',
            [],
            'Proyectos – Randall Arauz',
            '8PkBlO5JB3s'
        );
    }

    public function listJson(): void
    {
        $model = new ProjectModel($this->pdo);
        $data  = method_exists($model, 'allWithOrganization') ? $model->allWithOrganization() : $model->all();
        $this->json($data);
    }

    public function store(): void
    {
        $p = $_POST ?: $this->readJsonBody();
        $data = [
            'title'           => trim($p['title'] ?? ''),
            'date'            => $p['date'] ?? null,
            'organization_id' => isset($p['organization_id']) ? (int)$p['organization_id'] : null,
            'summary'         => trim($p['summary'] ?? ''),
            'pdf_url'         => trim($p['pdf_url'] ?? ''),
        ];
        if ($data['title'] === '') { $this->json(['error'=>'El título es obligatorio'], 422); return; }

        $id = (new ProjectModel($this->pdo))->create($data);
        $this->json(['status'=>'ok','id'=>$id], 201);
    }

    public function update(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { $this->json(['error'=>'id inválido'], 400); return; }

        $p = $_POST ?: $this->readJsonBody();
        $data = array_filter([
            'title'           => isset($p['title'])           ? trim($p['title'])           : null,
            'date'            => $p['date'] ?? null,
            'organization_id' => isset($p['organization_id']) ? (int)$p['organization_id']  : null,
            'summary'         => isset($p['summary'])         ? trim($p['summary'])         : null,
            'pdf_url'         => isset($p['pdf_url'])         ? trim($p['pdf_url'])         : null,
        ], fn($v) => $v !== null);

        $ok = (new ProjectModel($this->pdo))->update($id, $data);
        $this->json(['status'=> $ok ? 'ok' : 'no-change']);
    }

    public function destroy(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { $this->json(['error'=>'id inválido'], 400); return; }

        $ok = (new ProjectModel($this->pdo))->delete($id);
        $this->json(['status'=> $ok ? 'ok' : 'not-found']);
    }
}
