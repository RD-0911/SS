<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Conscriptos</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

   <!-- css -->
  <link rel="stylesheet" href="<?= base_url('css/lista.css') ?>">
</head>
<body>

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
  <!-- Header con título y estadísticas -->

    <h1 class="page-title">Gestión de Usuarios</h1>
  <!-- Card de búsqueda y filtros -->
  <div class="card card-custom mb-4">

    <div class="d-flex justify-content-between align-items-center">
          <h4 class="mb-0"><i class="bi bi-list-check me-2"></i></h4>
          <small class="badge bg-primary rounded-pill"> Total: <span class="fw-bold text-primar"><?= $total ?></span> registros </small>
        </div>
  
     
    <div class="card-body">
      <form method="get" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label fw-semibold">Búsqueda por nombre</label>
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
            <input type="text" name="buscar" class="form-control border-start-0" placeholder="Nombre o apellidos" value="<?= esc($buscar) ?>">
          </div>
        </div>
        
        <div class="col-md-3">
          <label class="form-label fw-semibold">Ordenar por</label>
          <select name="orden" class="form-select">
            <option value="">Más recientes primero</option>
            <option value="az" <?= $orden==='az'?'selected':'' ?>>A → Z</option>
            <option value="za" <?= $orden==='za'?'selected':'' ?>>Z → A</option>
          </select>
        </div>
        
        <div class="col-md-2">
          <label class="form-label fw-semibold">Registros por página</label>
          <select name="per_page" class="form-select">
            <?php foreach ([25,50,100,200] as $pp): ?>
              <option value="<?= $pp ?>" <?= $per_page==$pp?'selected':'' ?>><?= $pp ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-fill d-flex align-items-center justify-content-center">
            <i class="bi bi-search me-2"></i> Buscar
          </button>
          <button type="button" class="btn btn-success flex-fill d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#modalRegistro" id="btnNuevo">
            <i class="bi bi-plus-circle me-2"></i> Nuevo
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabla de conscriptos -->
  <div class="table-responsive table-custom mb-4">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre Completo</th>
          <th>CURP</th>
          <th>Teléfono</th>
          <th>Matricula</th>
          <th><!-- Columna para acciones --></th>
        </tr>
      </thead>
      <tbody>
        <?php if ($conscriptos): ?>
          <?php foreach ($conscriptos as $c): ?>
            <tr class="row-hover">
              <td data-label="ID"><span class="badge bg-light text-dark">#<?= esc($c['id']) ?></span></td>
              <td data-label="Nombre"><?= esc($c['nombre'].' '.$c['apellido_paterno'].' '.$c['apellido_materno']) ?></td>
              <td data-label="CURP"><?= esc($c['curp']) ?></td>
              <td data-label="Teléfono"><?= esc($c['telefono']) ?></td>
              <td data-label="Matrícula"><?= esc($c['matricula']) ?></td>

              <!-- Botones ocultos hasta hover -->
              <td class="acciones">
                <!-- Editar -->
                <button 
                  type="button" 
                  class="btn btn-sm btn-outline-primary btn-edit" 
                  data-id="<?= $c['id'] ?>"
                  data-bs-toggle="modal" 
                  data-bs-target="#modalRegistro">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <!-- Eliminar -->
               <form action="<?= base_url('conscriptos/eliminar/'.$c['id']) ?>" method="post" class="d-inline delete-form">
          <?= csrf_field() ?>
                            <button type="button" 
                   class="btn btn-sm btn-outline-danger" 
                  data-bs-toggle="modal" 
                 data-bs-target="#confirmDeleteModal" 
                data-id="<?= $c['id'] ?>">
                      <i class="bi bi-trash"></i>
                </button>
          </form>

              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-5">
              <div class="py-4">
                <i class="bi bi-person-x display-4 text-muted"></i>
                <p class="mt-3 text-muted">No se encontraron registros de conscriptos</p>
                <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#modalRegistro">
                  <i class="bi bi-plus-circle me-2"></i> Agregar primer conscripto
                </button>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Paginación -->
  <?php if ($conscriptos && $total > 0): ?>
  <div class="d-flex justify-content-between align-items-center mt-4">
    <div>
      <small class="text-muted">Mostrando <?= count($conscriptos) ?> de <?= $total ?> registros</small>
    </div>
    <nav>
      <ul class="pagination pagination-sm mb-0">
        <?php 
          $totalPages = ceil($total/$per_page);
          // Limitar el número de páginas visibles
          $startPage = max(1, $page - 2);
          $endPage = min($totalPages, $startPage + 4);
          $startPage = max(1, $endPage - 4);
          
          if ($startPage > 1): 
        ?>
          <li class="page-item">
            <a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>1])) ?>">1</a>
          </li>
          <?php if ($startPage > 2): ?>
            <li class="page-item disabled"><span class="page-link">...</span></li>
          <?php endif; ?>
        <?php endif; ?>
        
        <?php for($i = $startPage; $i <= $endPage; $i++): ?>
          <li class="page-item <?= $i==$page?'active':'' ?>">
            <a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        
        <?php if ($endPage < $totalPages): ?>
          <?php if ($endPage < $totalPages - 1): ?>
            <li class="page-item disabled"><span class="page-link">...</span></li>
          <?php endif; ?>
          <li class="page-item">
            <a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>$totalPages])) ?>"><?= $totalPages ?></a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
  <?php endif; ?>
</div>

<!-- Modal de Registro/Edición -->
<div class="modal fade" id="modalRegistro" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header bg-primary text-white" id="modalHeader">
        <h5 class="modal-title">
          <i class="bi bi-person-plus me-2"></i> Registrar Conscripto
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body bg-light">
        <!-- Card resumen (solo en editar) -->
        <div id="cardResumen" class="mb-4 d-none">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title text-primary mb-2" id="resumenNombre"></h5>
              <div class="row">
                <div class="col-md-4">
                  <p class="card-text mb-1"><b>CURP:</b> <span id="resumenCurp"></span></p>
                </div>
                <div class="col-md-4">
                  <p class="card-text mb-1"><b>Teléfono:</b> <span id="resumenTelefono"></span></p>
                </div>
                <div class="col-md-4">
                  <p class="card-text mb-0"><b>Matrícula:</b> <span id="resumenMatricula"></span></p>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Formulario -->
        <form id="formConscripto" action="<?= base_url('conscriptos/guardar'); ?>" method="post" class="needs-validation" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="id" id="conscripto_id" value="">

          <!-- Datos personales -->
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label for="nombre" class="form-label required">Nombre</label>
              <input type="text" name="nombre" id="nombre" class="form-control uppercase-input" maxlength="60" required>
            </div>
            <div class="col-md-4">
              <label for="apellido_paterno" class="form-label required">Apellido Paterno</label>
              <input type="text" name="apellido_paterno" id="apellido_paterno" class="form-control uppercase-input" maxlength="60" required>
            </div>
            <div class="col-md-4">
              <label for="apellido_materno" class="form-label required">Apellido Materno</label>
              <input type="text" name="apellido_materno" id="apellido_materno" class="form-control uppercase-input" maxlength="60" required>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-3">
              <label for="fecha_nacimiento" class="form-label required">Fecha de Nacimiento</label>
              <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" required>
            </div>
            
            <div class="col-md-3">
              <label for="lugar_nacimiento" class="form-label">Lugar de Nacimiento</label>
              <input type="text" name="lugar_nacimiento" id="lugar_nacimiento" class="form-control uppercase-input" maxlength="100">
            </div>
            <div class="col-md-2">
              <label for="curp" class="form-label required">CURP</label>
              <input type="text" name="curp" id="curp" class="form-control uppercase-input" minlength="18" maxlength="18" required>
            </div>
            <div class="col-md-2">
              <label for="telefono" class="form-label required">Teléfono</label>
              <input type="tel" name="telefono" id="telefono" class="form-control numeric-input" maxlength="10" required>
            </div>
           <!-- aqui iba -->

          <!-- Padres y tutor -->
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label for="nombre_padre" class="form-label">Nombre del Padre</label>
              <input type="text" name="nombre_padre" id="nombre_padre" class="form-control uppercase-input" maxlength="60">
            </div>
            <div class="col-md-4">
              <label for="nombre_madre" class="form-label">Nombre de la Madre</label>
              <input type="text" name="nombre_madre" id="nombre_madre" class="form-control uppercase-input" maxlength="60">
            </div>
            <div class="col-md-4">
              <label for="tutor" class="form-label">Tutor</label>
              <input type="text" name="tutor" id="tutor" class="form-control uppercase-input" maxlength="60">
            </div>
          </div>

          <!-- Estado civil, ocupación, escolaridad -->
          <div class="row g-3 mb-3">
            <div class="col-md-3">
              <label for="estado_civil" class="form-label required">Estado Civil</label>
              <select name="estado_civil" id="estado_civil" class="form-select" required>
                <option value="">Seleccione...</option>
                <?php foreach(['SOLTERO','CASADO','VIUDO','DIVORCIADO','SEPARADO'] as $opt): ?>
                  <option value="<?= $opt ?>"><?= $opt ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label for="ocupacion" class="form-label">Ocupación</label>
              <input type="text" name="ocupacion" id="ocupacion" class="form-control uppercase-input" maxlength="60">
            </div>
            <div class="col-md-3">
              <label for="sabe_leer" class="form-label">Sabe leer</label>
              <select name="sabe_leer" id="sabe_leer" class="form-select">
                <option value="">Seleccione...</option>
                <option value="SI">SI</option>
                <option value="NO">NO</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="nivel_escolar" class="form-label">Nivel Escolar</label>
              <select name="nivel_escolar" id="nivel_escolar" class="form-select">
                <option value="">Seleccione...</option>
                <option value="PRESCOLAR">PRESCOLAR</option>
                <option value="PRIMARIA">PRIMARIA</option>
                <option value="SECUNDARIA">SECUNDARIA</option>
                <option value="BACHILLERATO">BACHILLERATO</option>
                <option value="NIVEL SUPERIOR">NIVEL SUPERIOR</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-2">
              <label for="grado_escolar" class="form-label">Grado Escolar</label>
              <input type="number" name="grado_escolar" id="grado_escolar" class="form-control" min="0" max="20">
            </div>
            <div class="col-md-2">
              <label for="nivel_terminado" class="form-label">Nivel Terminado</label><br>
              <input type="hidden" name="nivel_terminado" value="0">
              <input type="checkbox" id="nivel_terminado" name="nivel_terminado" value="1">
            </div>
            <div class="col-md-4">
              <label for="bola" class="form-label">Bola</label>
              <select name="bola" id="bola" class="form-select">
                <option value="">Seleccione...</option>
                <option value="NEGRA">Negra</option>
                <option value="BLANCA">Blanca</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="matricula" class="form-label">Matrícula</label>
              <input type="text" id="matricula" name="matricula" class="form-control" value="<?= $matricula ?>" readonly>
            </div>
          </div>

          <!-- Domicilio -->
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label for="calle" class="form-label required">Calle</label>
              <select name="calle" id="calle" class="form-select" required>
                <option value="">Seleccione...</option>
                <?php foreach($calles as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= esc($c['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label for="colonia" class="form-label required">Colonia</label>
              <select name="colonia" id="colonia" class="form-select" required>
                <option value="">Seleccione...</option>
                <?php foreach($colonias as $col): ?>
                  <option value="<?= $col['id'] ?>"><?= esc($col['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2">
              <label for="numero" class="form-label">Número</label>
              <input type="text" name="numero" id="numero" class="form-control" maxlength="6">
            </div>
            <div class="col-md-2">
              <label for="numero_interior" class="form-label">Número Interior</label>
              <input type="text" name="numero_interior" id="numero_interior" class="form-control" maxlength="10">
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label for="colonia_fracc" class="form-label">Tipo Colonia</label>
              <select name="colonia_fracc" id="colonia_fracc" class="form-select">
                <option value="">Seleccione...</option>
                <option value="COLONIA">COLONIA</option>
                <option value="FRACCIONAMIENTO">FRACCIONAMIENTO</option>
                <option value="RESIDENCIAL">RESIDENCIAL</option>
              </select>
            </div>
                <div class="col-md-4">
              <label for="calle_andador" class="form-label">Calle/Andador</label>
              <select name="calle_andador" id="calle_andador" class="form-select">
                  <option value="">Seleccione...</option>
                <option value="CALLE">CALLE</option>
                <option value="ANDADOR">ANDADOR</option>
              </select>
            </div>
          </div>
            <div class="col-md-4">
              <label for="fecha_emision" class="form-label">Fecha Emisión</label>
              <input type="date" name="fecha_emision" id="fecha_emision" class="form-control" required>
            </div>
          </div>

          <!-- Acciones -->
          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              <i class="bi bi-x-circle"></i> Cancelar
            </button>
            <button type="submit" class="btn btn-success">
              <i class="bi bi-check2-circle"></i> Guardar
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>




<!-- Modal de confirmación -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-danger">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="confirmDeleteLabel">
          <i class="bi bi-exclamation-triangle me-2"></i> Confirmar eliminación
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-center">
        <p>¿Está seguro de que desea eliminar este conscripto?</p>
        <p class="text-muted">Esta acción no se puede deshacer.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle"></i> Cancelar
        </button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
          <i class="bi bi-trash"></i> Eliminar
        </button>
      </div>
    </div>
  </div>
</div>




<!--codigo -->

 <footer class="footer text-light py-4 mt-5">
    <div class="container text-center">
      <p class="mb-0">Dolores &copy; <?= date('Y'); ?></p>
    </div>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const modalRegistro = document.getElementById('modalRegistro');
  const formConscripto = document.getElementById('formConscripto');
  const modalTitle = document.querySelector('#modalRegistro .modal-title');
  const modalHeader = document.getElementById('modalHeader');
  const cardResumen = document.getElementById('cardResumen');
  
  // Convertir a mayúsculas automáticamente
  document.querySelectorAll('.uppercase-input').forEach(input => {
    input.addEventListener('input', function() {
      this.value = this.value.toUpperCase();
    });
  });
  
  // Solo permitir números en teléfono
  document.getElementById('telefono').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 10) {
      this.value = this.value.slice(0, 10);
    }
  });
  
  // Inicializar Select2 para selects con búsqueda
  $('#calle, #colonia').select2({
    allowClear: true,
    width: '100%',
    dropdownParent: $('#modalRegistro')
  });
  
  // Inicializar Select2 para selects sin búsqueda
  $('#estado_civil, #sabe_leer, #bola, #nivel_escolar, #colonia_fracc').select2({
    minimumResultsForSearch: Infinity,
    width: '100%',
    dropdownParent: $('#modalRegistro')
  });
  
  // Función para limpiar el formulario
  function limpiarFormulario() {
    formConscripto.reset();
    document.getElementById('conscripto_id').value = '';
    cardResumen.classList.add('d-none');
    modalHeader.classList.remove('bg-warning');
    modalHeader.classList.add('bg-primary');
    modalTitle.innerHTML = '<i class="bi bi-person-plus me-2"></i> Registrar Conscripto';
    formConscripto.action = "<?= base_url('conscriptos/guardar') ?>";
    
    // Resetear selects de Select2
    $('#calle, #colonia, #estado_civil, #sabe_leer, #bola, #nivel_escolar, #colonia_fracc').val(null).trigger('change');
    
    // Restablecer matrícula automática
    document.getElementById('matricula').value = "<?= $matricula ?>";
  }
  
  // Evento cuando se abre el modal para nuevo registro
  document.getElementById('btnNuevo').addEventListener('click', function() {
    limpiarFormulario();
    // Establecer fecha actual para fecha_emision
    document.getElementById('fecha_emision').value = new Date().toISOString().split('T')[0];
  });
  
  // Evento cuando se abre el modal para edición
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', function() {
      const id = this.dataset.id;
      
      // Cambiar apariencia del modal para edición
      modalHeader.classList.remove('bg-primary');
      modalHeader.classList.add('bg-warning');
      modalTitle.innerHTML = '<i class="bi bi-pencil-square me-2"></i> Editar Conscripto';
      formConscripto.action = "<?= base_url('conscriptos/actualizar') ?>";
      
      // Obtener datos del conscripto seleccionado
      fetch("<?= base_url('conscriptos/get/') ?>" + id)
        .then(response => response.json())
        .then(data => {
          if(data.success) {
            const c = data.conscripto;
            
            // Rellenar el formulario con los datos
            document.getElementById('conscripto_id').value = c.id;
            document.getElementById('nombre').value = c.nombre || '';
            document.getElementById('apellido_paterno').value = c.apellido_paterno || '';
            document.getElementById('apellido_materno').value = c.apellido_materno || '';
            document.getElementById('fecha_nacimiento').value = c.fecha_nacimiento || '';
            document.getElementById('lugar_nacimiento').value = c.lugar_nacimiento || '';
            document.getElementById('curp').value = c.curp || '';
            document.getElementById('telefono').value = c.telefono || '';
            document.getElementById('calle_andador').value = c.calle_andador || '';
            document.getElementById('nombre_padre').value = c.nombre_padre || '';
            document.getElementById('nombre_madre').value = c.nombre_madre || '';
            document.getElementById('tutor').value = c.tutor || '';
            document.getElementById('ocupacion').value = c.ocupacion || '';
            document.getElementById('grado_escolar').value = c.grado_escolar || '';
            document.getElementById('matricula').value = c.matricula || '';
            document.getElementById('numero').value = c.numero || '';
            document.getElementById('numero_interior').value = c.numero_interior || '';
            document.getElementById('fecha_emision').value = c.fecha_emision || '';
            
            // Campos de selección
            if (c.estado_civil) $('#estado_civil').val(c.estado_civil).trigger('change');
            if (c.sabe_leer) $('#sabe_leer').val(c.sabe_leer).trigger('change');
            if (c.bola) $('#bola').val(c.bola).trigger('change');
            if (c.calle) $('#calle').val(c.calle).trigger('change');
            if (c.colonia) $('#colonia').val(c.colonia).trigger('change');
            if (c.nivel_escolar) $('#nivel_escolar').val(c.nivel_escolar).trigger('change');
            if (c.colonia_fracc) $('#colonia_fracc').val(c.colonia_fracc).trigger('change');
            
            // Checkbox
            document.getElementById('nivel_terminado').checked = c.nivel_terminado == '1';
            
            // Mostrar card de resumen
            cardResumen.classList.remove('d-none');
            document.getElementById('resumenNombre').textContent = 
              `${c.nombre} ${c.apellido_paterno} ${c.apellido_materno}`;
            document.getElementById('resumenCurp').textContent = c.curp || '';
            document.getElementById('resumenTelefono').textContent = c.telefono || '';
            document.getElementById('resumenMatricula').textContent = c.matricula || '';
          }
        })
        .catch(error => {
          console.error('Error al obtener datos del conscripto:', error);
          alert('Error al cargar los datos del conscripto');
        });
    });
  });
  
  // Cuando se cierra el modal, limpiar el formulario
  modalRegistro.addEventListener('hidden.bs.modal', function () {
    limpiarFormulario();
  });
  
  // Validación del formulario
  formConscripto.addEventListener('submit', function(e){
    if (!formConscripto.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    formConscripto.classList.add('was-validated');
  });
});

 let deleteForm;

  // Cuando se abre el modal, guardamos el formulario correspondiente
  document.querySelectorAll('.delete-form button').forEach(btn => {
    btn.addEventListener('click', function () {
      deleteForm = this.closest('form');
    });
  });

  // Cuando confirman en el modal
  document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
    if (deleteForm) {
      deleteForm.submit();
    }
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