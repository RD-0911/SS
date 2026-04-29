<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Panel de Usuarios</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet"/>

  <!-- CSS propio -->
  <link rel="stylesheet" href="<?= base_url('css/home.css') ?>"/>

  <style>
    .bg-darkblue { background-color: var(--dark-blue, #152947) !important; color:#fff !important; }
    .btn-link.text-white:hover { opacity:.85; }
    .offcanvas-start { width:360px; }
    .badge-purple { background-color:#6f42c1; color:#fff; }
  </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4 px-0 rounded-0">
  <div class="container-fluid px-0 d-flex justify-content-between align-items-center rounded-0">
    <div class="d-flex align-items-center gap-2 w-100">
      <button class="btn btn-link text-white p-0 ms-0" id="navMenuIcon"
              data-bs-toggle="offcanvas" data-bs-target="#menuLateral"
              aria-label="Abrir menú" style="line-height:1;">
        <i class="bi bi-list" style="font-size:1.35rem;"></i>
      </button>

      <a class="navbar-brand d-flex align-items-center m-0" href="<?= site_url('panel') ?>">
        <span>Panel de Control</span>
      </a>

      <div class="ms-auto">
        <a href="<?= site_url('panel') ?>" class="btn btn-return">
          <i class="bi bi-arrow-left-circle me-1"></i> Regresar al Panel
        </a>
      </div>
    </div>
  </div>
</nav>

<div class="container py-4 main-content">
  <h1 class="page-title">Gestión de Usuarios</h1>

  <!-- Alertas -->
  <?php if(session()->getFlashdata('success')): ?>
    <div id="flash-success" class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>
      <?= session()->getFlashdata('success') ?>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
      setTimeout(()=>{const el=document.getElementById('flash-success'); if(el) new bootstrap.Alert(el).close();},3000);
    </script>
  <?php endif; ?>

  <?php if(session()->getFlashdata('error')): ?>
    <div id="flash-error" class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>
      <?= session()->getFlashdata('error') ?>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
      setTimeout(()=>{const el=document.getElementById('flash-error'); if(el) new bootstrap.Alert(el).close();},3000);
    </script>
  <?php endif; ?>

  <!-- Tabla usuarios -->
  <div class="users-card">
    <div class="card-header-custom">
      <div class="d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-list-check me-2"></i>Lista de Usuarios</h4>
        <span class="badge bg-primary rounded-pill"><?= count($usuarios) ?> usuarios</span>
      </div>
    </div>

    <div class="table-container">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Nombre</th>
            <th>Celular</th>
            <th>Área</th>
            <th>Correo</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($usuarios)): ?>
            <?php foreach ($usuarios as $user): ?>
              <tr id="row-<?= $user['Id'] ?>">
                <td><span class="badge bg-secondary"><?= $user['Id'] ?></span></td>
                <td class="col-usuario"><?= $user['usuario'] ?></td>
                <td class="col-nombre"><?= $user['Nombre'] ?></td>
                <td class="col-celular"><?= $user['celular'] ?></td>
                <td class="col-area"><span class="badge bg-info text-dark"><?= $user['Area'] ?></span></td>
                <td class="col-correo"><?= $user['Correo'] ?></td>
                <td class="col-estado"><span class="badge badge-purple"><?= $user['estado'] ?></span></td>
                <td>
                  <div class="d-flex flex-wrap gap-2">
                    <!-- EDITAR -->
                    <button type="button" class="btn btn-action btn-edit btn-sm"
                      data-bs-toggle="modal" data-bs-target="#editUserModal"
                      data-id="<?= $user['Id'] ?>"
                      data-usuario="<?= htmlspecialchars($user['usuario'], ENT_QUOTES) ?>"
                      data-nombre="<?= htmlspecialchars($user['Nombre'], ENT_QUOTES) ?>"
                      data-celular="<?= htmlspecialchars($user['celular'] ?? '', ENT_QUOTES) ?>"
                      data-area="<?= htmlspecialchars($user['Area'], ENT_QUOTES) ?>"
                      data-correo="<?= htmlspecialchars($user['Correo'], ENT_QUOTES) ?>">
                      <i class="bi bi-pencil me-1"></i> Editar
                    </button>

                    <!-- PERMISOS -->
                    <button type="button" class="btn btn-info btn-sm text-white btn-permisos"
                      data-bs-toggle="offcanvas" data-bs-target="#menuLateral"
                      data-id="<?= $user['Id'] ?>"
                      data-name="<?= htmlspecialchars($user['Nombre'], ENT_QUOTES) ?>">
                      <i class="bi bi-shield-lock me-1"></i> Permisos
                    </button>

                    <!-- ELIMINAR -->
                    <button type="button" class="btn btn-action btn-delete btn-sm"
                      data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                      data-id="<?= $user['Id'] ?>"
                      data-name="<?= htmlspecialchars($user['Nombre'], ENT_QUOTES) ?>">
                      <i class="bi bi-trash me-1"></i> Eliminar
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8">
                <div class="empty-state">
                  <i class="bi bi-people"></i>
                  <h5>No hay usuarios registrados</h5>
                  <p>Agrega nuevos usuarios para comenzar</p>
                </div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ============== OFFCANVAS PERMISOS ============== -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="menuLateral" aria-labelledby="menuLateralLabel">
  <div class="offcanvas-header bg-darkblue">
    <h5 class="offcanvas-title" id="menuLateralLabel"><i class="bi bi-sliders me-2"></i> Opciones</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
  </div>

  <div class="offcanvas-body">
    <ul class="nav nav-pills mb-3" id="menuTabs" role="tablist">
      <li class="nav-item"><button class="nav-link active" id="nav-tab" data-bs-toggle="tab" data-bs-target="#tab-nav" type="button"><i class="bi bi-compass"></i> Navegación</button></li>
      <li class="nav-item"><button class="nav-link" id="perm-tab" data-bs-toggle="tab" data-bs-target="#tab-perm" type="button"><i class="bi bi-shield-lock"></i> Permisos</button></li>
    </ul>

    <div class="tab-content">
      <!-- Navegación -->
      <div class="tab-pane fade show active" id="tab-nav" role="tabpanel">
        <div class="nav-tree">
          <ul class="tree list-unstyled">
            <li class="tree-item" data-node="panel">
              <div class="node">
                <button type="button" class="node-toggle" aria-expanded="true">
                  <i class="bi bi-caret-down-fill"></i>
                </button>
                <span class="node-label"><i class="bi bi-speedometer2 me-2"></i> Panel principal</span>
              </div>
              <ul class="tree-children list-unstyled ms-4">
                <li><a class="node-link" href="<?= site_url('home') ?>"><i class="bi bi-people me-2"></i> Usuarios</a></li>
                <li><a class="node-link" href="<?= site_url('panel/catalogo') ?>"><i class="bi bi-collection me-2"></i> Catálogo</a></li>
                <li><a class="node-link" href="<?= site_url('panel/conscriptos') ?>"><i class="bi bi-journal-text me-2"></i> Conscriptos</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>

      <!-- Permisos -->
      <div class="tab-pane fade" id="tab-perm" role="tabpanel">
        <div id="permUserBox" class="mb-2 d-none">
          <small class="text-muted">Editando permisos de:</small>
          <div class="fw-semibold" id="permUserName"></div>
        </div>

        <form id="formPermisos">
          <?= csrf_field() ?>
          <input type="hidden" name="user_id" id="permUserId"/>

          <div class="mb-3">
            <label for="permTipo" class="form-label">Rol de usuario</label>
            <select class="form-select" id="permTipo" name="tipo">
              <option value="2">Usuario (solo catálogo y conscriptos)</option>
              <option value="1">Administrador (todos los módulos)</option>
            </select>
          </div>

          <div class="d-grid">
            <button class="btn btn-primary" type="submit">
              <span class="spinner-border spinner-border-sm d-none" id="spinnerPerm"></span>
              Guardar cambios
            </button>
          </div>

          <div class="alert mt-3 d-none" id="permMsg"></div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- ============== /OFFCANVAS ============== -->

<!-- Footer -->
<footer class="footer">
  <div class="container text-center">
    <p class="mb-0">Dolores &copy; <?= date('Y'); ?></p>
  </div>
</footer>


  <!-- Scripts -->
  <script src="<?= base_url('js/guard.js') ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  // ---- Modal eliminar: set action y nombre ----
  const confirmDeleteModal = document.getElementById('confirmDeleteModal');
  confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const userId = button.getAttribute('data-id');
    const userName = button.getAttribute('data-name');
    const form = document.getElementById('deleteForm');
    form.action = "<?= site_url('home/eliminar') ?>/" + userId;
    document.getElementById('userName').textContent = userName;
  });

  // ---- Modal editar: llenar y set action ----
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      document.getElementById('edit-id').value      = id;
      document.getElementById('edit-usuario').value = btn.dataset.usuario || '';
      document.getElementById('edit-contrasena').value = '';
      document.getElementById('edit-nombre').value  = btn.dataset.nombre || '';
      document.getElementById('edit-celular').value = btn.dataset.celular || '';
      document.getElementById('edit-area').value    = btn.dataset.area || '';
      document.getElementById('edit-correo').value  = btn.dataset.correo || '';

      const form = document.getElementById('formEditUser');
      form.action = "<?= site_url('home/actualizar') ?>/" + id;
    });
  });

  // ---- Guardar edición por AJAX ----
  (function(){
    const form = document.getElementById('formEditUser');
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const fd = new FormData(form);
        const res = await fetch(form.action, {
          method: 'POST',
          body: fd,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) throw new Error('No se pudo guardar');

        const id      = fd.get('Id');
        const usuario = fd.get('usuario');
        const nombre  = fd.get('Nombre');
        const celular = fd.get('celular');
        const area    = fd.get('Area');
        const correo  = fd.get('Correo');

        const row = document.getElementById('row-' + id);
        if (row) {
          row.querySelector('.col-usuario').textContent = usuario;
          row.querySelector('.col-nombre').textContent  = nombre;
          row.querySelector('.col-celular').textContent = celular;
          row.querySelector('.col-area').innerHTML      = '<span class="badge bg-info text-dark">' + (area || '') + '</span>';
          row.querySelector('.col-correo').textContent  = correo;

          const btnEdit = row.querySelector('.btn-edit');
          if (btnEdit) {
            btnEdit.dataset.usuario = usuario;
            btnEdit.dataset.nombre  = nombre;
            btnEdit.dataset.celular = celular || '';
            btnEdit.dataset.area    = area || '';
            btnEdit.dataset.correo  = correo;
          }
        }

        // Cerrar modal
        const modalEl = document.getElementById('editUserModal');
        (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl)).hide();

      } catch (err) {
        alert(err.message || 'Error al guardar');
      }
    });
  })();

  // ---- Offcanvas: abrir en Permisos desde cada fila ----
  document.querySelectorAll('.btn-permisos').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.id;
      const name = btn.dataset.name || 'Usuario';

      document.getElementById('permUserId').value = id;
      document.getElementById('permUserName').textContent = name + ' (ID ' + id + ')';

      // Precargar tipo actual
      try {
        const res = await fetch("<?= site_url('home/permisosDe') ?>/" + id);
        if (res.ok) {
          const data = await res.json();
          if (data.tipo) document.getElementById('permTipo').value = data.tipo;
        }
      } catch (_) {}
    });
  });

  // ---- Guardar permisos (tipo) ----
  document.getElementById('formPermisos').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('permUserId').value;
    const tipo = document.getElementById('permTipo').value;
    const msg = document.getElementById('permMsg');
    const spinner = document.getElementById('spinnerPerm');
    spinner.classList.remove('d-none');

    try {
      const fd = new FormData();
      fd.append('tipo', tipo);
      fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

      const res = await fetch("<?= site_url('home/guardarPermisos') ?>/" + id, { method: 'POST', body: fd });
      const data = await res.json();

      if (data.success) {
        msg.textContent = 'Cambios guardados correctamente';
        msg.className = 'alert alert-success mt-3';
      } else {
        msg.textContent = data.message || 'Error al guardar';
        msg.className = 'alert alert-danger mt-3';
      }
    } catch (err) {
      msg.textContent = 'Error inesperado';
      msg.className = 'alert alert-danger mt-3';
    } finally {
      spinner.classList.add('d-none');
      msg.classList.remove('d-none');
    }
  });

  // --------- No-cache ----------
  (function () {
    const BASE = "<?= base_url() ?>";
    function clearCachesAndStorage() {
      try {
        localStorage.clear();
        sessionStorage.clear();
        if ("caches" in window) {
          caches.keys().then(keys => keys.forEach(k => caches.delete(k)));
        }
        document.cookie.split(";").forEach(c => {
          document.cookie = c.trim().split("=")[0] + "=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/";
        });
      } catch (e) { console.warn("Error limpiando storage:", e); }
    }
    window.addEventListener("pageshow", function (event) {
      if (event.persisted || performance.getEntriesByType("navigation")[0]?.type === "back_forward") {
        clearCachesAndStorage();
        location.replace(location.href);
      }
    });
    window.addEventListener("popstate", function () {
      if (location.pathname.includes("panel")) {
        fetch(BASE + "/auth/logout", { method: "GET", credentials: "same-origin" })
          .catch(() => {})
          .finally(() => {
            clearCachesAndStorage();
            location.replace(BASE + "/auth");
          });
      }
    });
    document.addEventListener("DOMContentLoaded", function () { clearCachesAndStorage(); });
    document.querySelectorAll(".logout-btn").forEach(btn => {
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        fetch(BASE + "/auth/logout", { method: "GET", credentials: "same-origin" })
          .catch(() => {})
          .finally(() => {
            clearCachesAndStorage();
            location.replace(BASE + "/auth");
          });
      });
    });
  })();
</script>

</body>
</html>