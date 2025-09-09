<?php
declare(strict_types=1);

namespace Controllers;

use Models\ProfileModel;

final class ProfileController extends BaseController
{
    public function index(): void
    {
        $this->render(
            __DIR__ . '/../views/profile.html',
            [],
            'Perfil – Randall Arauz',
            'z2t8bbDUR5A'
        );
    }

    public function getJson(): void
    {
        $data = (new ProfileModel($this->pdo))->get();
        $this->json($data ?? []);
    }

    public function save(): void
    {
        $p = $_POST ?: $this->readJsonBody();
        $data = array_filter([
            'name'      => isset($p['name'])      ? trim($p['name'])      : null,
            'bio'       => isset($p['bio'])       ? trim($p['bio'])       : null,
            'photo_url' => isset($p['photo_url']) ? trim($p['photo_url']) : null,
            'cv_url'    => isset($p['cv_url'])    ? trim($p['cv_url'])    : null,
        ], fn($v) => $v !== null);

        if (!isset($data['name'])) { $this->json(['error'=>'El nombre es obligatorio'], 422); return; }

        $id = (new ProfileModel($this->pdo))->upsert($data);
        $this->json(['status'=>'ok','id'=>$id]);
    }
}
