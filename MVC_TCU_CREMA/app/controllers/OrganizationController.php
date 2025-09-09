<?php
declare(strict_types=1);

namespace Controllers;

use Models\OrganizationModel;

final class OrganizationController extends BaseController
{
    public function index(): void
    {
        $this->render(
            __DIR__ . '/../views/organizations.html',
            [],
            'Organizaciones – Randall Arauz',
            '1suU8yRVwEI'
        );
    }

    public function listJson(): void
    {
        $data = (new OrganizationModel($this->pdo))->all();
        $this->json($data);
    }

    public function store(): void
    {
        $p = $_POST ?: $this->readJsonBody();
        $data = [
            'name'        => trim($p['name']        ?? ''),
            'logo_url'    => trim($p['logo_url']    ?? ''),
            'description' => trim($p['description'] ?? ''),
            'website'     => trim($p['website']     ?? ''),
        ];
        if ($data['name'] === '') { $this->json(['error'=>'El nombre es obligatorio'], 422); return; }

        $id = (new OrganizationModel($this->pdo))->create($data);
        $this->json(['status'=>'ok','id'=>$id], 201);
    }

    public function update(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { $this->json(['error'=>'id inválido'], 400); return; }

        $p = $_POST ?: $this->readJsonBody();
        $data = array_filter([
            'name'        => isset($p['name'])        ? trim($p['name'])        : null,
            'logo_url'    => isset($p['logo_url'])    ? trim($p['logo_url'])    : null,
            'description' => isset($p['description']) ? trim($p['description']) : null,
            'website'     => isset($p['website'])     ? trim($p['website'])     : null,
        ], fn($v) => $v !== null);

        $ok = (new OrganizationModel($this->pdo))->update($id, $data);
        $this->json(['status'=> $ok ? 'ok' : 'no-change']);
    }

    public function destroy(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { $this->json(['error'=>'id inválido'], 400); return; }

        $ok = (new OrganizationModel($this->pdo))->delete($id);
        $this->json(['status'=> $ok ? 'ok' : 'not-found']);
    }
}
