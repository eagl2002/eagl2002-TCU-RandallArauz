<?php
declare(strict_types=1);

/* ========= Sesión ========= */
session_name('tcu_admin');
session_set_cookie_params([
  'lifetime' => 0,
  'path'     => '/',
  'domain'   => '',
  'secure'   => false,   // true si usas HTTPS
  'httponly' => true,
  'samesite' => 'Lax',
]);
session_start();

/* ========= Errores en dev ========= */
error_reporting(E_ALL);
ini_set('display_errors', '1');

/* ========= Autoload ========= */
spl_autoload_register(function (string $class): void {
    $map = [
        'Controllers\\' => __DIR__ . '/../app/controllers/',
        'Models\\'      => __DIR__ . '/../app/models/',
    ];
    foreach ($map as $prefix => $base) {
        if (str_starts_with($class, $prefix)) {
            $rel  = substr($class, strlen($prefix));
            $file = $base . str_replace('\\', '/', $rel) . '.php';
            if (is_file($file)) { require $file; return; }
        }
    }
});

/* ========= DB (MySQL obligatorio) ========= */
$cfg = __DIR__ . '/../app/config/db.php';
if (!is_file($cfg)) { http_response_code(500); exit("Falta app/config/db.php"); }
$pdo = require $cfg;
if (!$pdo instanceof PDO) { http_response_code(500); exit("db.php no devolvió PDO"); }
if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') {
  http_response_code(500); exit("Driver incorrecto (debe ser mysql).");
}

/* ========= Helpers de auth / CSRF / noindex ========= */
function is_logged_in(): bool { return !empty($_SESSION['uid']); }
function noindex(): void { header('X-Robots-Tag: noindex, nofollow'); }
function require_auth_page(): void {
  if (!is_logged_in()) { header('Location: /login', true, 302); exit; }
  noindex();
}
function require_auth_api(string $method): void {
  header('Content-Type: application/json; charset=utf-8');
  noindex();
  if (!is_logged_in()) { http_response_code(401); echo json_encode(['error'=>'auth']); exit; }
  if (in_array($method, ['POST','PUT','PATCH','DELETE'], true)) {
    $hdr = $_SERVER['HTTP_X_CSRF'] ?? '';
    $tok = $_SESSION['csrf'] ?? '';
    if (!$hdr || !$tok || !hash_equals($tok, $hdr)) {
      http_response_code(419); echo json_encode(['error'=>'csrf']); exit;
    }
  }
}

/* ========= Controllers ========= */
use Controllers\{
  HomeController,
  OrganizationController,
  ProjectController,
  ProfileController,
  AdminController,
  AuthController
};

/* ========= Router ========= */
// URI normalizada
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri = rtrim($uri, '/'); if ($uri === '') $uri = '/';

// Método efectivo (soporta override por header y por query ?_method=PUT)
$rawMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$override  = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? ($_GET['_method'] ?? null);
$method    = strtoupper($override ? (string)$override : (string)$rawMethod);

// Opcional: tratar HEAD como GET
if ($method === 'HEAD') { $method = 'GET'; }

// Preflight/OPTIONS para APIs admin
if (str_starts_with($uri, '/admin/api/') && $method === 'OPTIONS') {
  noindex();
  header('Content-Type: application/json; charset=utf-8');
  http_response_code(204);
  exit;
}

switch (true) {
  /* ----- Público ----- */
  case $uri === '/' || $uri === '/home':
    (new HomeController($pdo))->index(); break;

  case $uri === '/organizations' && $method === 'GET':
    (new OrganizationController($pdo))->index(); break;
  case $uri === '/organizations/list.json':
    (new OrganizationController($pdo))->listJson(); break;

  case $uri === '/projects' && $method === 'GET':
    (new ProjectController($pdo))->index(); break;
  case $uri === '/projects/list.json':
    (new ProjectController($pdo))->listJson(); break;

  case $uri === '/profile' && $method === 'GET':
    (new ProfileController($pdo))->index(); break;
  case $uri === '/profile/get.json':
    (new ProfileController($pdo))->getJson(); break;

  /* ----- Login (solo quien escriba /login) ----- */
  case $uri === '/login' && $method === 'GET':
    noindex();
    (new AuthController($pdo))->showLogin(); break;

  case $uri === '/login' && $method === 'POST':
    noindex();
    (new AuthController($pdo))->login(); break;

  case $uri === '/logout' && in_array($method, ['GET','POST'], true):
    noindex();
    (new AuthController($pdo))->logout(); break;

  /* ----- Admin SPA + APIs (protegido) ----- */
  case $uri === '/admin' && $method === 'GET':
    require_auth_page();
    (new AdminController($pdo))->spa(); break;

  case $uri === '/admin/api/organizations':
    require_auth_api($method);
    (new AdminController($pdo))->apiOrganizations(); break;

  case $uri === '/admin/api/projects':
    require_auth_api($method);
    (new AdminController($pdo))->apiProjects(); break;

  case $uri === '/admin/api/profile':
    require_auth_api($method);
    (new AdminController($pdo))->apiProfile(); break;

  /* ----- 404 ----- */
  default:
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "404 Not Found: {$uri}";
}
