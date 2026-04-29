<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- css -->
  <link rel="stylesheet" href="<?= base_url('css/auth.css') ?>">
</head>
<body>

<div class="login-container">
  <div class="login-card">
    <div class="card-header">
      <h3><i class="bi bi-shield-lock me-2"></i>Iniciar Sesión</h3>
    </div>
    
    <div class="card-body">
      <!-- Mensajes -->
      <?php if(session()->getFlashdata('error')): ?>
        <div id="flash-error" class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <?= session()->getFlashdata('error') ?>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if(session()->getFlashdata('success')): ?>
        <div id="flash-success" class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill"></i>
          <?= session()->getFlashdata('success') ?>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Formulario de login -->
      <form method="post" action="<?= base_url('auth/login') ?>">
        <?= csrf_field() ?>
        
        <div class="mb-3">
          <label class="form-label">Usuario</label>
          <div class="input-group">
            <i class="bi bi-person input-icon"></i>
            <input type="text" name="usuario" class="form-control input-with-icon" required placeholder="Ingresa tu usuario">
          </div>
        </div>
        
        <div class="mb-4">
          <label class="form-label">Contraseña</label>
          <div class="input-group">
            <i class="bi bi-lock input-icon"></i>
            <input type="password" name="contrasena" id="password" class="form-control input-with-icon" required placeholder="Ingresa tu contraseña">
            <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
          </div>
        </div>
        
        <button class="btn btn-login">
          <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
        </button>
      </form>

      <div class="register-link">
        <p>¿No tienes cuenta? <a href="<?= base_url('registro') ?>">Regístrate aquí</a></p>
      </div>
    </div>
  </div>
  
  <div class="footer">
    <p>Dolores &copy; <?= date('Y'); ?></p>
  </div>
</div>

<script>
  // Mostrar/ocultar contraseña
  document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    
    // Cambiar icono
    this.classList.toggle('bi-eye');
    this.classList.toggle('bi-eye-slash');
  });
  
  // Ocultar mensajes automáticamente
  setTimeout(() => {
    const success = document.getElementById('flash-success');
    if(success) {
      const bsAlert = new bootstrap.Alert(success);
      bsAlert.close();
    }

    const error = document.getElementById('flash-error');
    if(error) {
      const bsAlert = new bootstrap.Alert(error);
      bsAlert.close();
    }
  }, 3000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>