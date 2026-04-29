<form id="formConscripto" action="<?= base_url('conscriptos/guardar'); ?>" method="post" class="needs-validation" novalidate>
  <?= csrf_field() ?>

  <!-- Datos personales -->
  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <label for="nombre" class="form-label required">Nombres</label>
      <input type="text" name="nombre" id="nombre" class="form-control"
             value="<?= esc(old('nombre')) ?>" maxlength="60" required>
    </div>
    <div class="col-md-4">
      <label for="apellido_paterno" class="form-label required">Apellido Paterno</label>
      <input type="text" name="apellido_paterno" id="apellido_paterno" class="form-control"
             value="<?= esc(old('apellido_paterno')) ?>" maxlength="60" required>
    </div>
    <div class="col-md-4">
      <label for="apellido_materno" class="form-label required">Apellido Materno</label>
      <input type="text" name="apellido_materno" id="apellido_materno" class="form-control"
             value="<?= esc(old('apellido_materno')) ?>" maxlength="60" required>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-3">
      <label for="fecha_nacimiento" class="form-label required">Fecha de Nacimiento</label>
      <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control"
             value="<?= esc(old('fecha_nacimiento')) ?>" required>
    </div>
    
    <div class="col-md-3">
      <label for="lugar_nacimiento" class="form-label">Lugar de Nacimiento</label>
      <input type="text" name="lugar_nacimiento" id="lugar_nacimiento" class="form-control"
             value="<?= esc(old('lugar_nacimiento')) ?>" maxlength="100">
    </div>
    <div class="col-md-2">
      <label for="curp" class="form-label required">CURP</label>
      <input type="text" name="curp" id="curp" class="form-control"
             value="<?= esc(old('curp')) ?>" minlength="18" maxlength="18" required>
    </div>
    <div class="col-md-2">
      <label for="telefono" class="form-label required">Teléfono</label>
      <input type="tel" name="telefono" id="telefono" class="form-control"
             value="<?= esc(old('telefono')) ?>" maxlength="10" required>
    </div>
  </div>

  <!-- Padres y tutor -->
  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <label for="nombre_padre" class="form-label">Nombre del Padre</label>
      <input type="text" name="nombre_padre" id="nombre_padre" class="form-control" value="<?= esc(old('nombre_padre')) ?>" maxlength="60">
    </div>
    <div class="col-md-4">
      <label for="nombre_madre" class="form-label">Nombre de la Madre</label>
      <input type="text" name="nombre_madre" id="nombre_madre" class="form-control" value="<?= esc(old('nombre_madre')) ?>" maxlength="60">
    </div>
    <div class="col-md-4">
      <label for="tutor" class="form-label">Tutor</label>
      <input type="text" name="tutor" id="tutor" class="form-control" value="<?= esc(old('tutor')) ?>" maxlength="60">
    </div>
  </div>

  <!-- Estado civil, ocupación, escolaridad -->
  <div class="row g-3 mb-3">
    <div class="col-md-3">
      <label for="estado_civil" class="form-label required">Estado Civil</label>
      <select name="estado_civil" id="estado_civil" class="form-select" required>
        <option value="">Seleccione...</option>
        <?php foreach(['SOLTERO','CASADO','VIUDO','DIVORCIADO','SEPARADO'] as $opt): ?>
          <option value="<?= $opt ?>" <?= old('estado_civil')===$opt?'selected':'' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label for="ocupacion" class="form-label">Ocupación</label>
      <input type="text" name="ocupacion" id="ocupacion" class="form-control" value="<?= esc(old('ocupacion')) ?>" maxlength="60">
    </div>
    <div class="col-md-3">
      <label for="sabe_leer" class="form-label">Sabe leer</label>
      <select name="sabe_leer" id="sabe_leer" class="form-select">
        <option value="SI" <?= old('sabe_leer')==='SI'?'selected':'' ?>>SI</option>
        <option value="NO" <?= old('sabe_leer')==='NO'?'selected':'' ?>>NO</option>
      </select>
    </div>
    <div class="col-md-3">
      <label for="nivel_escolar" class="form-label">Nivel Escolar</label>
      <input type="text" name="nivel_escolar" id="nivel_escolar" class="form-control" value="<?= esc(old('nivel_escolar')) ?>" maxlength="50">
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-2">
      <label for="grado_escolar" class="form-label">Grado Escolar</label>
      <input type="number" name="grado_escolar" id="grado_escolar" class="form-control"
             value="<?= esc(old('grado_escolar')) ?>" min="0" max="20">
    </div>
    <div class="col-md-2">
      <label for="nivel_terminado" class="form-label">Nivel Terminado</label><br>
      <input type="hidden" name="nivel_terminado" value="0">
      <input type="checkbox" id="nivel_terminado" name="nivel_terminado" value="1" <?= old('nivel_terminado')==='1'?'checked':'' ?>>
    </div>
    <div class="col-md-4">
      <label for="bola" class="form-label">Bola</label>
      <select name="bola" id="bola" class="form-select">
        <option value="NEGRA" <?= old('bola')==='NEGRA'?'selected':'' ?>>Negra</option>
        <option value="BLANCA" <?= old('bola')==='BLANCA'?'selected':'' ?>>Blanca</option>
      </select>
    </div>
    <div class="col-md-4">
      <label for="matricula" class="form-label">Matrícula</label>
      <input type="text" id="matricula" name="matricula" class="form-control" readonly
             value="<?= esc(old('matricula', $matricula ?? '')) ?>">
    </div>
  </div>

  <!-- Domicilio -->
  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <label for="calle" class="form-label required">Calle</label>
      <select name="calle" id="calle" class="form-select" required>
        <option value="">Seleccione...</option>
        <?php $sel = old('calle'); foreach($calles as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $sel==$c['id']?'selected':'' ?>><?= esc($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label for="colonia" class="form-label required">Colonia</label>
      <select name="colonia" id="colonia" class="form-select" required>
        <option value="">Seleccione...</option>
        <?php $sel = old('colonia'); foreach($colonias as $col): ?>
          <option value="<?= $col['id'] ?>" <?= $sel==$col['id']?'selected':'' ?>><?= esc($col['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label for="numero" class="form-label">Número</label>
      <input type="text" name="numero" id="numero" class="form-control" value="<?= esc(old('numero')) ?>" maxlength="6">
    </div>
    <div class="col-md-2">
      <label for="numero_interior" class="form-label">Número Interior</label>
      <input type="text" name="numero_interior" id="numero_interior" class="form-control" value="<?= esc(old('numero_interior')) ?>" maxlength="10">
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <label for="colonia_fracc" class="form-label">Tipo Colonia</label>
      <input type="text" name="colonia_fracc" id="colonia_fracc" class="form-control" value="<?= esc(old('colonia_fracc')) ?>" maxlength="30">
    </div>
    <div class="col-md-4">
      <label for="fecha_emision" class="form-label">Fecha Emisión</label>
      <input type="date" name="fecha_emision" id="fecha_emision" class="form-control" value="<?= esc(old('fecha_emision', date('Y-m-d'))) ?>" required>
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

<!-- Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('formConscripto');

  // Bloquear Enter en inputs/selects
  document.addEventListener('keydown', function(e){
    if (e.key === 'Enter' && (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT')) {
      e.preventDefault();
    }
  });

  // Validación
  form.addEventListener('submit', function(e){
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
      alert(" Debes completar todos los campos obligatorios antes de guardar.");
      return;
    }
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Guardando...';
    form.classList.add('was-validated');
  });

  // Inicializar TODOS los selects dentro del modal con Select2
  $('#modalRegistro select').select2({
    allowClear: true,
    width: '100%',
    dropdownParent: $('#modalRegistro')
  });
});
</script>
