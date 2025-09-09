<?php
declare(strict_types=1);

namespace Controllers;

final class AdminController extends BaseController
{
    /** ============ VISTA ÚNICA ============ */
    public function spa(): void
    {
        $this->render(
            __DIR__ . '/../views/admin/dashboard.php',
            [],
            'Admin – Dashboard',
            '8PkBlO5JB3s'
        );
    }

    /** ============ HELPERS ============ */
    private function model(string $base)
    {
        $c1 = "\\Models\\{$base}Model";
        $c2 = "\\Models\\{$base}";
        if (class_exists($c1)) return new $c1($this->pdo);
        if (class_exists($c2)) return new $c2($this->pdo);
        throw new \RuntimeException("Modelo no encontrado: {$base}");
    }

    /** Método efectivo respetando override del front */
    private function method(): string
    {
        $raw = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $ovh = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? ($_GET['_method'] ?? null);
        return strtoupper($ovh ? (string)$ovh : (string)$raw);
    }

    private function jd(): array { return $this->readJsonBody(); }
    private function ok(mixed $data = ['ok'=>true], int $status = 200): void { $this->json($data, $status); }
    private function bad(string $m, int $s=400): void { $this->json(['error'=>$m], $s); }

    /** ============ API ORGANIZATIONS ============ */
    public function apiOrganizations(): void
    {
        $m   = $this->method();
        $org = $this->model('Organization');

        if ($m === 'GET') {
            $this->ok($org->all());
            return;
        }

        if ($m === 'POST') {
            $p = $this->jd();
            $name = trim($p['name'] ?? '');
            if ($name === '') { $this->bad('El nombre es obligatorio', 422); return; }
            $id = $org->create([
                'name'        => $name,
                'logo_url'    => trim($p['logo_url'] ?? ''),
                'description' => trim($p['description'] ?? ''),
                'website'     => trim($p['website'] ?? ''),
            ]);
            $this->ok(['id'=>$id], 201);
            return;
        }

        if ($m === 'PUT' || $m === 'PATCH') {
            $p  = $this->jd();
            $id = (int)($p['id'] ?? ($_GET['id'] ?? 0));
            if ($id <= 0) { $this->bad('id requerido', 422); return; }
            unset($p['id']);
            $ok = $org->update($id, array_filter([
                'name'        => array_key_exists('name',$p)        ? trim((string)$p['name'])        : null,
                'logo_url'    => array_key_exists('logo_url',$p)    ? trim((string)$p['logo_url'])    : null,
                'description' => array_key_exists('description',$p) ? trim((string)$p['description']) : null,
                'website'     => array_key_exists('website',$p)     ? trim((string)$p['website'])     : null,
            ], fn($v)=>$v!==null));
            $this->ok(['updated'=>$ok]);
            return;
        }

        if ($m === 'DELETE') {
            // soporta id por query o body
            $p  = $this->jd();
            $id = (int)($p['id'] ?? ($_GET['id'] ?? 0));
            if ($id <= 0) { $this->bad('id requerido', 422); return; }
            $ok = $org->delete($id);
            $this->ok(['deleted'=>$ok], $ok ? 200 : 404);
            return;
        }

        $this->bad('Método no permitido', 405);
    }

    /** ============ API PROJECTS ============ */
    public function apiProjects(): void
    {
        $m  = $this->method();
        $pr = $this->model('Project');

        if ($m === 'GET') {
            $data = method_exists($pr, 'allWithOrganization') ? $pr->allWithOrganization() : $pr->all();
            $this->ok($data);
            return;
        }

        if ($m === 'POST') {
            $p = $this->jd();
            $title = trim($p['title'] ?? '');
            if ($title === '') { $this->bad('El título es obligatorio', 422); return; }
            $id = $pr->create([
                'title'           => $title,
                'date'            => $p['date'] ?? null,
                'organization_id' => isset($p['organization_id']) ? (int)$p['organization_id'] : null,
                'summary'         => trim($p['summary'] ?? ''),
                'pdf_url'         => trim($p['pdf_url'] ?? ''),
            ]);
            $this->ok(['id'=>$id], 201);
            return;
        }

        if ($m === 'PUT' || $m === 'PATCH') {
            $p  = $this->jd();
            $id = (int)($p['id'] ?? ($_GET['id'] ?? 0));
            if ($id <= 0) { $this->bad('id requerido', 422); return; }
            unset($p['id']);
            $ok = $pr->update($id, array_filter([
                'title'           => array_key_exists('title',$p)           ? trim((string)$p['title'])           : null,
                'date'            => array_key_exists('date',$p)            ? ($p['date'] ?: null)                : null,
                'organization_id' => array_key_exists('organization_id',$p) ? ( ($p['organization_id']!==null && $p['organization_id']!=='') ? (int)$p['organization_id'] : null ) : null,
                'summary'         => array_key_exists('summary',$p)         ? trim((string)$p['summary'])         : null,
                'pdf_url'         => array_key_exists('pdf_url',$p)         ? trim((string)$p['pdf_url'])         : null,
            ], fn($v)=>$v!==null));
            $this->ok(['updated'=>$ok]);
            return;
        }

        if ($m === 'DELETE') {
            $p  = $this->jd();
            $id = (int)($p['id'] ?? ($_GET['id'] ?? 0));
            if ($id <= 0) { $this->bad('id requerido', 422); return; }
            $ok = $pr->delete($id);
            $this->ok(['deleted'=>$ok], $ok ? 200 : 404);
            return;
        }

        $this->bad('Método no permitido', 405);
    }

    /** ============ API PROFILE (uno solo) ============ */
    public function apiProfile(): void
    {
        $m  = $this->method();
        $pf = $this->model('Profile');

        if ($m === 'GET') {
            $this->ok($pf->get() ?? []);
            return;
        }

        if ($m === 'PUT' || $m === 'PATCH' || $m === 'POST') {
            $p = $this->jd();
            $name = trim($p['name'] ?? '');
            if ($name === '') { $this->bad('El nombre es obligatorio', 422); return; }
            $id = $pf->upsert([
                'name'      => $name,
                'bio'       => trim($p['bio'] ?? ''),
                'photo_url' => trim($p['photo_url'] ?? ''),
                'cv_url'    => trim($p['cv_url'] ?? ''),
            ]);
            $this->ok(['id'=>$id]);
            return;
        }

        $this->bad('Método no permitido', 405);
    }
}
