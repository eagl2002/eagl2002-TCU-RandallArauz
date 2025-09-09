<?php
// app/views/layout.php

$title     = $title     ?? 'Site';
$bgVideoId = $bgVideoId ?? '8PkBlO5JB3s';
$viewFile  = $viewFile  ?? __DIR__ . '/index.html';

// Fallbacks seguros para la vista
if (!is_string($viewFile) || !file_exists($viewFile)) {
  $candidate = __DIR__ . '/' . basename((string)$viewFile ?: 'index.html');
  $viewFile  = file_exists($candidate) ? $candidate : __DIR__ . '/index.html';
}

// Como el servidor corre con -t public, la raíz de URLs es "/"
$baseUrl = ''; // no necesitamos calcular nada raro
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($title) ?></title>

  <!-- CSS sale de /public/assets/styles.css -->
  <link rel="stylesheet" href="/assets/styles.css" />
</head>
<body>
  <div class="video-background" aria-hidden="true">
    <iframe
      src="https://www.youtube-nocookie.com/embed/<?= urlencode($bgVideoId) ?>?autoplay=1&mute=1&controls=0&loop=1&playlist=<?= urlencode($bgVideoId) ?>"
      title="Background video" frameborder="0" allow="autoplay; fullscreen" loading="lazy">
    </iframe>
  </div>
  <div class="video-overlay" aria-hidden="true"></div>

  <header class="nav">
    <div class="container nav__inner">
      <a class="brand" href="/home"><span class="brand__dot"></span> Randall Arauz</a>
      <nav class="menu">
        <a href="/profile">Perfil</a>
        <a href="/organizations">Organizaciones</a>
        <a href="/projects">Proyectos</a>
      </nav>
    </div>
  </header>

  <main><?php require $viewFile; ?></main>

  <footer class="footer footer--fixed">
    <div class="container footer__inner">
      <p>© <?= date('Y') ?> Randall Arauz</p>
    </div>
  </footer>
</body>
</html>
<?php if (!empty($_SESSION['csrf'])): ?>
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf']) ?>">
  <script>window.CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;</script>
<?php endif; ?>
