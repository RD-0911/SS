<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="card shadow-lg p-4 rounded-4" style="max-width: 500px; width:100%;">
  <h3 class="text-center mb-4">Editar Usuario</h3>

  <!-- Mensajes flash -->
  <?php if(session()->getFlashdata('error')): ?>
    <div id="flash-error" class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>
  <?php if(session()->getFlashdata('success')): ?>
    <div id="flash-success" class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <form method="post" action="<?= site_url('home/actualizar/'.$usuario['Id']) ?>">
    <?= csrf_field() ?>

    <div class="mb-3">
      <label class="form-label">Usuario</label>
      <input type="text" name="usuario" class="form-control" value="<?= $usuario['usuario'] ?>" required maxlength="50">
    </div>

    <div class="mb-3">
      <label class="form-label">Contraseña (dejar vacío para no cambiar)</label>
      <input type="password" name="contrasena" class="form-control" maxlength="255">
    </div>

    <div class="mb-3">
      <label class="form-label">Nombre</label>
      <input type="text" name="Nombre" class="form-control" value="<?= $usuario['Nombre'] ?>" required maxlength="100">
    </div>

    <div class="mb-3">
      <label class="form-label">Celular</label>
      <input type="tel" 
             name="celular" 
             class="form-control" 
             value="<?= $usuario['celular'] ?>" 
             required 
             pattern="\d{10}" 
             maxlength="10" 
             title="Ingresa 10 dígitos"
             oninput="this.value = this.value.replace(/[^0-9]/g, '')">
    </div>

    <div class="mb-3">
      <label class="form-label">Área</label>
      <input type="text" name="Area" class="form-control" value="<?= $usuario['Area'] ?>" required maxlength="100">
    </div>

    <div class="mb-3">
      <label class="form-label">Correo</label>
      <input type="email" name="Correo" class="form-control" value="<?= $usuario['Correo'] ?>" required maxlength="100">
    </div>

    <div class="d-flex justify-content-between">
      <a href="<?= site_url('home') ?>" class="btn btn-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    </div>
  </form>
</div>

<!-- Script para ocultar mensajes automáticamente -->
<script>
  setTimeout(() => {
    const success = document.getElementById('flash-success');
    if(success) success.style.display = 'none';

    const error = document.getElementById('flash-error');
    if(error) error.style.display = 'none';
  }, 700);

  //regrea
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

</body>
</html>
