<section class="section container">
  <div class="card glass" style="max-width:420px;margin:40px auto">
    <h2 style="margin:0 0 12px">Iniciar sesión</h2>
    <?php if (!empty($error)): ?>
      <p class="muted" style="color:#ff9b9b">⚠️ <?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form class="form" method="post" action="/login">
      <label>Usuario
        <input name="username" autocomplete="username" required>
      </label>
      <label>Contraseña
        <input name="password" type="password" autocomplete="current-password" required>
      </label>
      <button class="btn btn--primary" type="submit">Entrar</button>
    </form>
  </div>
</section>
