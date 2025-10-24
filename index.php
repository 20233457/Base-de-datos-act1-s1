<?php
session_start();
if (!isset($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$error = $_SESSION['flash_error'] ?? null; unset($_SESSION['flash_error']);
$success = $_SESSION['flash_success'] ?? null; unset($_SESSION['flash_success']);
$remember = $_COOKIE['remember_user'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='login') {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { $_SESSION['flash_error'] = 'Sesión inválida.'; header('Location: index.php'); exit; }
    $u = trim($_POST['usuario'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u !== '' && $p !== '') {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $u;
        if (!empty($_POST['remember'])) { setcookie('remember_user', $u, time()+60*60*24*30, '/', '', false, true); } else { setcookie('remember_user','',time()-3600,'/'); }
        $_SESSION['flash_success'] = 'Bienvenido ' . htmlspecialchars($u);
        header('Location: dashboard.php'); exit;
    } else {
        $_SESSION['flash_error'] = 'Escribe usuario y contraseña.';
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html>
<html lang="es" data-bs-theme="auto">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Acceso</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root { --glass-bg: rgba(255,255,255,.6); --glass-bd: rgba(255,255,255,.35); }
body { min-height:100dvh; display:grid; place-items:center; background: radial-gradient(circle at 10% 10%, #e9f2ff, transparent 40%), radial-gradient(circle at 90% 20%, #ffe9f4, transparent 35%), radial-gradient(circle at 50% 90%, #e8fff2, transparent 40%); }
.card-glass { backdrop-filter: blur(8px); background: var(--glass-bg); border:1px solid var(--glass-bd); border-radius:1.25rem; }
.brand { font-weight:800; letter-spacing:.5px; }
.btn-loading .spinner-border{ width:1rem;height:1rem; }
.toggle-eye { cursor:pointer; }
</style>
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5">
      <div class="card card-glass shadow-lg">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="brand h4 m-0">Acceso</span>
            <button id="themeToggle" class="btn btn-sm btn-outline-secondary">Tema</button>
          </div>
          <?php if($error): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div><?php endif; ?>
          <?php if($success): ?><div class="alert alert-success py-2"><?= htmlspecialchars($success) ?></div><?php endif; ?>
          <form method="post" id="loginForm" novalidate>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="login">
            <div class="mb-3">
              <label for="usuario" class="form-label">Usuario</label>
              <input type="text" class="form-control" id="usuario" name="usuario" value="<?= htmlspecialchars($remember) ?>" required>
              <div class="invalid-feedback">Escribe tu usuario.</div>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Contraseña</label>
              <div class="input-group">
                <input type="password" class="form-control" id="password" name="password" required>
                <button class="btn btn-outline-secondary toggle-eye" type="button" id="togglePass">Ver</button>
              </div>
              <div class="invalid-feedback">Escribe tu contraseña.</div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember" <?= $remember ? 'checked' : '' ?>>
                <label class="form-check-label" for="remember">Recordarme</label>
              </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-loading" id="btnLogin"><span class="spinner-border me-2 d-none" role="status" aria-hidden="true"></span><span>Entrar</span></button>
          </form>
        </div>
      </div>
      <div class="text-center mt-3 small text-secondary"></div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  const form = document.getElementById('loginForm');
  const btn = document.getElementById('btnLogin');
  const spinner = btn.querySelector('.spinner-border');
  form.addEventListener('submit', e => {
    if (!form.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
    form.classList.add('was-validated');
    if (form.checkValidity()) { spinner.classList.remove('d-none'); btn.setAttribute('disabled','disabled'); }
  });
  const toggle = document.getElementById('togglePass');
  const pass = document.getElementById('password');
  toggle.addEventListener('click', () => { pass.type = pass.type === 'password' ? 'text' : 'password'; });
  const themeBtn = document.getElementById('themeToggle');
  const setTheme = t => { document.documentElement.setAttribute('data-bs-theme', t); localStorage.setItem('theme', t); };
  const current = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  setTheme(current);
  themeBtn.addEventListener('click', () => setTheme(document.documentElement.getAttribute('data-bs-theme')==='dark'?'light':'dark'));
})();
</script>
</body>
</html>
