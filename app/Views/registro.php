<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- css -->
  <link rel="stylesheet" href="<?= base_url('css/registro.css') ?>">
</head>
<body>

<div class="register-container">
  <div class="register-card">
    <div class="card-header">
      <h3><i class="bi bi-person-plus me-2"></i>Registro de Usuario</h3>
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

      <form method="post" action="<?= base_url('registro') ?>">
        <?= csrf_field() ?>
        
        <div class="row">
          <!-- Usuario -->
          <div class="col-md-6 mb-3">
            <label class="form-label">Usuario</label>
            <div class="input-group">
              <i class="bi bi-person input-icon"></i>
              <input type="text" name="usuario" class="form-control input-with-icon" required maxlength="50" placeholder="Nombre de usuario">
            </div>
          </div>

          <!-- Contraseña -->
          <div class="col-md-6 mb-3">
            <label class="form-label">Contraseña</label>
            <div class="input-group">
              <i class="bi bi-lock input-icon"></i>
              <input type="password" name="contrasena" id="password" class="form-control input-with-icon" required maxlength="255" placeholder="Crea una contraseña">
              <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
            </div>
          </div>
        </div>

        <!-- Nombre -->
        <div class="mb-3">
          <label class="form-label">Nombre Completo</label>
          <div class="input-group">
            <i class="bi bi-card-text input-icon"></i>
            <input type="text" name="Nombre" class="form-control input-with-icon" required maxlength="100" placeholder="Ingresa tu nombre completo">
          </div>
        </div>

        <div class="row">
          <!-- Celular -->
          <div class="col-md-6 mb-3">
            <label class="form-label">Celular</label>
            <div class="input-group">
              <i class="bi bi-phone input-icon"></i>
              <input type="text" name="celular" class="form-control input-with-icon" required pattern="\d{10}" maxlength="10" minlength="10"
                     oninput="this.value=this.value.replace(/[^0-9]/g,'');" placeholder="10 dígitos">
            </div>
            <small class="form-text text-muted">Debe contener exactamente 10 dígitos</small>
          </div>

          <!-- Área -->
          <div class="col-md-6 mb-3">
            <label class="form-label">Área/Departamento</label>
            <div class="input-group">
              <i class="bi bi-building input-icon"></i>
              <input type="text" name="Area" class="form-control input-with-icon" required maxlength="100" placeholder="Ej. Ventas, Soporte">
            </div>
          </div>
        </div>

        <!-- Correo -->
        <div class="mb-4">
          <label class="form-label">Correo Electrónico</label>
          <div class="input-group">
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" name="Correo" class="form-control input-with-icon" required maxlength="100" placeholder="tu.correo@ejemplo.com">
          </div>
        </div>

        <button class="btn btn-register">
          <i class="bi bi-person-plus me-2"></i>Crear Cuenta
        </button>
      </form>

      <div class="login-link">
        <p>¿Ya tienes cuenta? <a href="<?= base_url('auth') ?>">Inicia Sesión aquí</a></p>
      </div>
    </div>
  </div>
  
  <div class="footer">
    <p>Sistema de Gestión &copy; <?= date('Y'); ?></p>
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

  // Función para limpiar el cache y evitar ver el historial
  function limpiarCacheNavegacion() {
    // Limpiar el cache de la página actual
    if ('caches' in window) {
      caches.keys().then(function(names) {
        for (let name of names) {
          caches.delete(name);
        }
      });
    }
    
    // Reemplazar el estado actual para que no sea accesible con el botón "Atrás"
    window.history.replaceState(null, null, window.location.href);
    
    // Deshabilitar el cache para esta página
    window.onpageshow = function(event) {
      if (event.persisted) {
        window.location.reload();
      }
    };
  }

  // Ejecutar la función cuando se intente regresar
  window.addEventListener('beforeunload', function() {
    limpiarCacheNavegacion();
  });

  // También ejecutar cuando la página se cargue
  window.addEventListener('load', function() {
    // Reemplazar el estado para que no se pueda volver atrás
    if (window.history && window.history.replaceState) {
      window.history.replaceState(null, null, window.location.href);
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>