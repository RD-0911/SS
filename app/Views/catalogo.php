<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catálogo Jerárquico</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- css -->
  <link rel="stylesheet" href="<?= base_url('css/catalago.css') ?>">

  <!-- CSRF (CI4) -->
  <meta name="csrf-token-name" content="<?= csrf_token() ?>">
  <meta name="csrf-token" content="<?= csrf_hash() ?>">

</head>
<body class="bg-light">

  <!-- Alert Notification -->
  <div class="alert-notification alert alert-dismissible fade show" role="alert">
    <span id="notification-message"></span>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>

 <!-- Navbar sin redondeo -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4 px-0 rounded-0">
  <div class="container-fluid px-0 rounded-0 d-flex justify-content-between align-items-center">
    <a class="navbar-brand d-flex align-items-center m-0" href="<?= site_url('panel') ?>">
       <i class="bi bi-shield-check me-2"></i>
      <span>Panel de Control</span>
    </a>

    <div class="d-flex align-items-center">
      <a href="<?= site_url('panel') ?>" class="btn btn-return">
        <i class="bi bi-arrow-left-circle me-1"></i> Regresar al Panel
      </a>
    </div>
  </div>
</nav>


  <div class="container py-4">
    <h1 class="section-title">Gestión de Localidades, Colonias y Calles</h1>
    
    <!-- Botones de opciones en horizontal -->
    <div class="horizontal-buttons">
      <button class="btn-category btn-primary-custom" data-category="localidades">
        <i class="bi bi-geo-alt-fill"></i>
        Localidades
      </button>
      
      <button class="btn-category btn-success-custom" data-category="colonias">
        <i class="bi bi-building"></i>
        Colonias
      </button>
      
      <button class="btn-category btn-info-custom" data-category="calles">
        <i class="bi bi-signpost-2-fill"></i>
        Calles
      </button>
    </div>

    <!-- Mensaje inicial -->
    <div id="noTableMessage" class="no-table-message">
      <i class="bi bi-table" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
      <h4>Seleccione una categoría para ver los registros</h4>
      <p>Haga clic en uno de los botones de arriba para mostrar la tabla correspondiente</p>
    </div>

    <!-- Tabla para Localidades -->
    <div class="table-container" id="tablaLocalidades">
      <div class="table-header">
        <h5 class="mb-0"><i class="bi bi-geo-alt-fill me-2"></i>Registros de Localidades</h5>
        <div class="header-actions">
          <div class="search-box">
            <i class="bi bi-search me-2"></i>
            <input type="text" id="searchLocalidades" placeholder="Buscar localidad...">
          </div>
          <button class="btn btn-action btn-primary" id="btnAgregarLocalidad">
            <i class="bi bi-plus-circle me-1"></i> Agregar
          </button>
          <button class="btn btn-action btn-warning" id="btnEditarLocalidad">
            <i class="bi bi-pencil-square me-1"></i> Editar
          </button>
          <button class="btn btn-action btn-danger" id="btnEliminarLocalidad">
            <i class="bi bi-trash me-1"></i> Eliminar
          </button>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($localidades as $loc): ?>
            <tr data-id="<?= $loc['id'] ?>">
              <td><?= $loc['id'] ?></td>
              <td><?= esc($loc['nombre']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Tabla para Colonias -->
    <div class="table-container" id="tablaColonias">
      <div class="table-header">
        <h5 class="mb-0"><i class="bi bi-building me-2"></i>Registros de Colonias</h5>
        <div class="header-actions">
          <div class="search-box">
            <i class="bi bi-search me-2"></i>
            <input type="text" id="searchColonias" placeholder="Buscar colonia...">
          </div>
          <div>
            <select id="filtroLocalidadColonias" class="form-select" style="width: 200px; display: inline-block;">
              <option value="">Todas las localidades</option>
              <?php foreach($localidades as $loc): ?>
                <option value="<?= $loc['id'] ?>"><?= esc($loc['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button class="btn btn-action btn-primary" id="btnAgregarColonia">
            <i class="bi bi-plus-circle me-1"></i> Agregar
          </button>
          <button class="btn btn-action btn-warning" id="btnEditarColonia">
            <i class="bi bi-pencil-square me-1"></i> Editar
          </button>
          <button class="btn btn-action btn-danger" id="btnEliminarColonia">
            <i class="bi bi-trash me-1"></i> Eliminar
          </button>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Localidad</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($colonias as $col): ?>
            <tr data-id="<?= $col['id'] ?>" data-localidad="<?= $col['localidad'] ?>">
              <td><?= $col['id'] ?></td>
              <td><?= esc($col['nombre']) ?></td>
              <td><?= $col['localidad'] ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Tabla para Calles -->
    <div class="table-container" id="tablaCalles">
      <div class="table-header">
        <h5 class="mb-0"><i class="bi bi-signpost-2-fill me-2"></i>Registros de Calles</h5>
        <div class="header-actions">
          <div class="search-box">
            <i class="bi bi-search me-2"></i>
            <input type="text" id="searchCalles" placeholder="Buscar calle...">
          </div>
          <div>
            <select id="filtroLocalidadCalles" class="form-select" style="width: 200px; display: inline-block;">
              <option value="">Todas las localidades</option>
              <?php foreach($localidades as $loc): ?>
                <option value="<?= $loc['id'] ?>"><?= esc($loc['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button class="btn btn-action btn-primary" id="btnAgregarCalle">
            <i class="bi bi-plus-circle me-1"></i> Agregar
          </button>
          <button class="btn btn-action btn-warning" id="btnEditarCalle">
            <i class="bi bi-pencil-square me-1"></i> Editar
          </button>
          <button class="btn btn-action btn-danger" id="btnEliminarCalle">
            <i class="bi bi-trash me-1"></i> Eliminar
          </button>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Localidad</th>
              <th>Municipio</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($calles as $cal): ?>
            <tr data-id="<?= $cal['id'] ?>" data-localidad="<?= $cal['localidad'] ?>">
              <td><?= $cal['id'] ?></td>
              <td><?= esc($cal['nombre']) ?></td>
              <td><?= $cal['localidad'] ?></td>
              <td><?= $cal['municipio'] ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal Agregar/Editar -->
  <div class="modal fade" id="modalCatalogo" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="formCatalogo">
          <div class="modal-header">
            <h5 class="modal-title" id="modalTitulo">Agregar</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="tipo" name="tipo">
            <input type="hidden" id="idElemento" name="id">
            <div class="mb-3">
              <label for="nombreElemento" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="nombreElemento" name="nombre" required>
            </div>
            <div class="mb-3" id="divLocalidadSelect">
              <label for="localidadSelect" class="form-label">Localidad</label>
              <select class="form-select" id="localidadSelect" name="localidad">
                <option value="">Seleccione una localidad</option>
                <?php foreach($localidades as $loc): ?>
                  <option value="<?= $loc['id'] ?>"><?= esc($loc['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="municipio-info" id="municipioInfo">
              <i class="bi bi-info-circle"></i> Para las calles, el campo municipio se establecerá automáticamente con el valor 10.
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle me-1"></i> Guardar
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Confirmar Eliminar -->
  <div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirmar Eliminación</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <i class="bi bi-exclamation-triangle text-danger" style="font-size: 2rem;"></i>
          <p class="mt-3 mb-0">¿Está seguro de que desea eliminar este elemento?</p>
          <p class="text-muted small">Esta acción no se puede deshacer.</p>
        </div>
        <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-danger" id="confirmEliminar">
            <i class="bi bi-trash me-1"></i> Eliminar
          </button>
        </div>
      </div>
    </div>
  </div>

   <footer class="footer text-light py-4 mt-5">
    <div class="container text-center">
      <p class="mb-0">Dolores &copy; <?= date('Y'); ?></p>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/es.js"></script>
  
  <script>
  $(function () {
    // Variables globales
    let currentCategory = '';
    let selectedRow = null;
    let selectedId = null;
    
    // CSRF vars
    let csrfName = $('meta[name="csrf-token-name"]').attr('content');
    let csrfHash = $('meta[name="csrf-token"]').attr('content');

    // Inicializar Select2 para los filtros
    $('#filtroLocalidadColonias, #filtroLocalidadCalles').select2({
      width: '100%',
      language: 'es',
      placeholder: 'Filtrar por localidad'
    });

    // Mostrar notificación
    function showNotification(message, type = 'success') {
      const notification = $('.alert-notification');
      notification.removeClass('alert-success alert-danger alert-warning');
      
      if (type === 'success') {
        notification.addClass('alert-success');
      } else if (type === 'error') {
        notification.addClass('alert-danger');
      } else {
        notification.addClass('alert-warning');
      }
      
      $('#notification-message').text(message);
      notification.fadeIn();
      
      // Ocultar después de 5 segundos
      setTimeout(() => {
        notification.fadeOut();
      }, 5000);
    }

    // Mostrar/ocultar tabla según categoría seleccionada
    $('.btn-category').on('click', function() {
      const category = $(this).data('category');
      
      // Si ya está activo, ocultar la tabla y desactivar el botón
      if ($(this).hasClass('active')) {
        $(this).removeClass('active');
        $('#tabla' + category.charAt(0).toUpperCase() + category.slice(1)).hide();
        $('#noTableMessage').show();
        currentCategory = '';
        selectedRow = null;
        selectedId = null;
        return;
      }
      
      // Remover clase active de todos los botones
      $('.btn-category').removeClass('active');
      // Agregar clase active al botón clickeado
      $(this).addClass('active');
      
      // Ocultar todas las tablas
      $('.table-container').hide();
      $('#noTableMessage').hide();
      
      // Mostrar la tabla correspondiente
      $('#tabla' + category.charAt(0).toUpperCase() + category.slice(1)).show();
      
      // Actualizar categoría actual
      currentCategory = category;
      
      // Reiniciar selección
      selectedRow = null;
      selectedId = null;
      $('tr').removeClass('table-active');
    });

    // Seleccionar fila de la tabla
    $(document).on('click', '.table-container tbody tr', function() {
      $('tr').removeClass('table-active');
      $(this).addClass('table-active');
      selectedRow = $(this);
      selectedId = $(this).data('id');
    });

    // Búsqueda en tiempo real
    $('#searchLocalidades').on('keyup', function() {
      const value = $(this).val().toLowerCase();
      $("#tablaLocalidades tbody tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });
    
    $('#searchColonias').on('keyup', function() {
      const value = $(this).val().toLowerCase();
      $("#tablaColonias tbody tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });
    
    $('#searchCalles').on('keyup', function() {
      const value = $(this).val().toLowerCase();
      $("#tablaCalles tbody tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });

    // Filtrar por localidad
    $('#filtroLocalidadColonias').on('change', function() {
      const localidadId = $(this).val();
      $("#tablaColonias tbody tr").each(function() {
        const trLocalidad = $(this).data('localidad');
        if (!localidadId || trLocalidad == localidadId) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });
    });

    $('#filtroLocalidadCalles').on('change', function() {
      const localidadId = $(this).val();
      $("#tablaCalles tbody tr").each(function() {
        const trLocalidad = $(this).data('localidad');
        if (!localidadId || trLocalidad == localidadId) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });
    });

    // Helper AJAX
    function postAjax(url, data, done, fail) {
      data = data || {};
      data[csrfName] = csrfHash;

      $.ajax({
        url: url,
        type: 'POST',
        data: data,
        dataType: 'json'
      })
      .done(function (resp) {
        if (resp && resp.token) {
          csrfHash = resp.token;
          $('meta[name="csrf-token"]').attr('content', csrfHash);
        }
        if (resp && resp.status === 'ok') {
          done && done(resp);
        } else {
          const errorMsg = resp.message || 'Error inesperado';
          showNotification(errorMsg, 'error');
          fail && fail(resp);
        }
      })
      .fail(function (xhr) {
        console.error(xhr.responseText || xhr.statusText);
        let errorMsg = 'Error de red/servidor: ' + xhr.status;
        
        if (xhr.responseJSON && xhr.responseJSON.message) {
          errorMsg = xhr.responseJSON.message;
        }
        
        showNotification(errorMsg, 'error');
        fail && fail(xhr);
      });
    }

    // Abrir modal agregar
    $('#btnAgregarLocalidad, #btnAgregarColonia, #btnAgregarCalle').on('click', function() {
      const id = $(this).attr('id');
      let tipo;
      
      if (id === 'btnAgregarLocalidad') tipo = 'localidad';
      else if (id === 'btnAgregarColonia') tipo = 'colonia';
      else if (id === 'btnAgregarCalle') tipo = 'calles';
      
      abrirModal(tipo, 'agregar');
    });

    // Abrir modal editar
    $('#btnEditarLocalidad, #btnEditarColonia, #btnEditarCalle').on('click', function() {
      if (!selectedRow) {
        showNotification('Seleccione un elemento para editar', 'warning');
        return;
      }
      
      const id = $(this).attr('id');
      let tipo;
      
      if (id === 'btnEditarLocalidad') tipo = 'localidad';
      else if (id === 'btnEditarColonia') tipo = 'colonia';
      else if (id === 'btnEditarCalle') tipo = 'calles';
      
      abrirModal(tipo, 'editar');
    });

    // Abrir modal eliminar
    $('#btnEliminarLocalidad, #btnEliminarColonia, #btnEliminarCalle').on('click', function() {
      if (!selectedRow) {
        showNotification('Seleccione un elemento para eliminar', 'warning');
        return;
      }
      
      const id = $(this).attr('id');
      let tipo;
      
      if (id === 'btnEliminarLocalidad') tipo = 'localidad';
      else if (id === 'btnEliminarColonia') tipo = 'colonia';
      else if (id === 'btnEliminarCalle') tipo = 'calles';
      
      abrirEliminar(tipo);
    });

    // Abrir modal agregar/editar
    function abrirModal(tipo, modo) {
      $('#tipo').val(tipo);
      $('#idElemento').val('');
      $('#nombreElemento').val('');
      $('#localidadSelect').val('');
      $('#divLocalidadSelect').toggle(tipo !== 'localidad');
      $('#municipioInfo').toggle(tipo === 'calles');

      if (modo === 'editar') {
        $('#idElemento').val(selectedId);
        const nombre = selectedRow.find('td:eq(1)').text();
        $('#nombreElemento').val(nombre);

        if (tipo !== 'localidad') {
          const locId = selectedRow.data('localidad');
          $('#localidadSelect').val(locId);
        }

        $('#modalTitulo').text('Editar ' + tipo);
      } else {
        $('#modalTitulo').text('Agregar ' + tipo);
      }

      new bootstrap.Modal(document.getElementById('modalCatalogo')).show();
    }

    // Eliminar
    let tipoEliminar = '';
    function abrirEliminar(tipo) {
      tipoEliminar = tipo;
      new bootstrap.Modal(document.getElementById('modalEliminar')).show();
    }

    $('#confirmEliminar').on('click', function(){
      const url = '<?= site_url('catalogo/eliminar') ?>/' + tipoEliminar + '/' + selectedId;
      postAjax(url, {}, function(resp) {
        if (resp && resp.status === 'ok') {
          // Cerrar el modal de eliminación
          $('#modalEliminar').modal('hide');
          
          // Eliminar la fila de la tabla
          selectedRow.remove();
          selectedRow = null;
          selectedId = null;
          
          showNotification('Elemento eliminado correctamente');
        }
      });
    });

    // Guardar
    $('#formCatalogo').on('submit', function(e){
      e.preventDefault();
      const tipo = $('#tipo').val();
      const id   = $('#idElemento').val();

      const data = { nombre: $('#nombreElemento').val().trim() };

      if (tipo !== 'localidad') {
        data.localidad = $('#localidadSelect').val();
      }

      // Agregar campo municipio con valor 10 para calles
      if (tipo === 'calles') {
        data.municipio = 10;
      }

      const url = '<?= site_url('catalogo') ?>/' + (id ? 'editar' : 'agregar') + '/' + tipo + (id ? '/' + id : '');
      
      postAjax(url, data, function(resp) {
        // Cerrar modal
        $('#modalCatalogo').modal('hide');
        showNotification('Operación realizada correctamente');
        
        // Recargar la página para ver los cambios
        setTimeout(() => {
          location.reload();
        }, 1500);
      });
    });

    // Mostrar mensaje inicial
    $('#noTableMessage').show();
  });

//no-cache
  (function () {
  const BASE = "<?= base_url() ?>";

  //  Limpieza de todo cache y storage
  function clearCachesAndStorage() {
    try {
      // Local y session storage
      localStorage.clear();
      sessionStorage.clear();

      // CacheStorage (Service Workers, PWA)
      if ("caches" in window) {
        caches.keys().then(keys => keys.forEach(k => caches.delete(k)));
      }

      // Forzar expiración de cookies propias (básico)
      document.cookie.split(";").forEach(function (c) {
        document.cookie = c.trim().split("=")[0] + 
          "=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/";
      });
    } catch (e) {
      console.warn("Error limpiando storage:", e);
    }
  }

  //  Si la página viene del BFCache (back/forward), recarga limpio
  window.addEventListener("pageshow", function (event) {
    if (event.persisted || performance.getEntriesByType("navigation")[0]?.type === "back_forward") {
      clearCachesAndStorage();
      location.replace(location.href);
    }
  });

  //  Si se presiona atrás estando en el panel → logout forzado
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

  //  Ejecutar limpieza siempre al cargar la vista privada
  document.addEventListener("DOMContentLoaded", function () {
    clearCachesAndStorage();
  });

  //  Logout seguro desde botón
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