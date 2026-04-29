<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Conscripto</title>

  <!-- Bootstrap + Icons + Fuente -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    :root{ --brand:#0d6efd; --brand-2:#6ea8fe; }
    body{ background:#f5f7fb; font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans"; }
    .form-container{ background:#fff; border-radius:14px; box-shadow:0 10px 30px rgba(13,110,253,.08); overflow:hidden; max-width:1100px; }
    .form-header{ background:linear-gradient(135deg, var(--brand), var(--brand-2)); color:#fff; display:flex; align-items:center; gap:.75rem; padding:18px 22px; font-weight:600; font-size:1.15rem; }
    .form-header .badge-subtitle{ background:rgba(255,255,255,.2); border:1px solid rgba(255,255,255,.35); font-weight:500; }
    .section-title{ font-weight:600; font-size:.95rem; color:#0b2447; display:flex; align-items:center; gap:.5rem; margin:14px 0 8px; }
    .section-title i{ color:var(--brand); }
    .required::after{ content:" *"; color:#dc3545; }
    .form-control:focus, .form-select:focus{ box-shadow:0 0 0 .2rem rgba(13,110,253,.15); border-color:var(--brand); }
    [data-upper="1"]{ text-transform: uppercase; }
    .actions-sticky{ position: sticky; bottom: 0; background:#fff; border-top:1px solid rgba(0,0,0,.06); padding:12px; display:flex; justify-content:flex-end; gap:.5rem; z-index:5; }
    @media (max-width:767.98px){ .actions-sticky{ position: static; border-top:0; padding:0; } }
    @media (prefers-color-scheme: dark){
      body{ background:#0b1220; color:#e8eaed; }
      .form-container{ background:#0f1629; box-shadow:none; }
      .section-title{ color:#e8eaed; }
      .actions-sticky{ background:#0f1629; border-color:#1f2a44; }
      .form-control, .form-select{ background:#0b1220; border-color:#1f2a44; color:#e8eaed; }
      .form-control::placeholder{ color:#9aa4b2; }
    }
  </style>
</head>
<body>

<div class="container py-4 py-md-5">
  <div class="form-container mx-auto">
    <div class="form-header">
      <i class="bi bi-person-badge fs-4"></i>
      <div>
        Registrar Nuevo Conscripto
        <span class="badge rounded-pill badge-subtitle ms-2">Formulario</span>
      </div>
    </div>

    <div class="p-3 p-md-4">
      <form action="<?= base_url('conscriptos/guardar'); ?>" method="post" class="needs-validation" novalidate>
        <?= csrf_field() ?>

        <!-- Datos del Conscripto -->
        <div class="section-title"><i class="bi bi-person-lines-fill"></i> Datos del Conscripto</div>
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label for="nombre" class="form-label required">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required
                   value="<?= esc(old('nombre')) ?>" data-upper="1"
                   pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{2,60}$" autocomplete="given-name"
                   placeholder="NOMBRE">
            <div class="invalid-feedback">Escribe un nombre válido (solo letras y espacios, 2–60).</div>
          </div>
          <div class="col-md-4">
            <label for="apellido_paterno" class="form-label required">Apellido Paterno</label>
            <input type="text" name="apellido_paterno" id="apellido_paterno" class="form-control" required
                   value="<?= esc(old('apellido_paterno')) ?>" data-upper="1"
                   pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{2,60}$" autocomplete="additional-name"
                   placeholder="APELLIDO PATERNO">
            <div class="invalid-feedback">Apellido paterno inválido.</div>
          </div>
          <div class="col-md-4">
            <label for="apellido_materno" class="form-label required">Apellido Materno</label>
            <input type="text" name="apellido_materno" id="apellido_materno" class="form-control" required
                   value="<?= esc(old('apellido_materno')) ?>" data-upper="1"
                   pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{2,60}$" autocomplete="family-name"
                   placeholder="APELLIDO MATERNO">
            <div class="invalid-feedback">Apellido materno inválido.</div>
          </div>
        </div>

        <!-- Nacimiento y contacto -->
        <div class="section-title mt-2"><i class="bi bi-calendar-event"></i> Nacimiento y contacto</div>
        <div class="row g-3 mb-3">
          <div class="col-md-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
              <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control"
                     value="<?= esc(old('fecha_nacimiento')) ?>">
            </div>
            <div class="form-text">Debe ser mayor de 18 años.</div>
            <div class="invalid-feedback">Debes ser mayor de 18 años.</div>
          </div>

          <!-- CLASE (año de nacimiento) -->
          <div class="col-md-2">
            <label for="clase" class="form-label">Clase</label>
            <input type="text" name="clase" id="clase" class="form-control" readonly
                   value="<?= esc(old('clase')) ?>" inputmode="numeric" pattern="^\d{4}$" placeholder="AAAA">
            <div class="form-text"></div>
          </div>

          <div class="col-md-3">
            <label for="lugar_nacimiento" class="form-label">Lugar de Nacimiento</label>
            <input type="text" name="lugar_nacimiento" id="lugar_nacimiento" class="form-control"
                   value="<?= esc(old('lugar_nacimiento')) ?>" data-upper="1" autocomplete="address-level2"
                   placeholder="CIUDAD / ESTADO">
          </div>
          <div class="col-md-2">
            <label for="curp" class="form-label required">CURP 
              <i class="bi bi-info-circle" data-bs-toggle="tooltip" title="18 caracteres. Ej: ABCD010203HDFRRS09"></i>
            </label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-card-text"></i></span>
              <input type="text" name="curp" id="curp" class="form-control" maxlength="18" minlength="18" required
                     value="<?= esc(old('curp')) ?>" data-upper="1" placeholder="INGRESA TU CURP"
                     pattern="^[A-Z][AEIOU][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CL|CM|CS|CH|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z0-9]\d$">
            </div>
            <div class="invalid-feedback">CURP inválida.</div>
          </div>
          <div class="col-md-2">
            <label for="telefono" class="form-label required">Teléfono</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-telephone"></i></span>
              <input type="tel" name="telefono" id="telefono" class="form-control" maxlength="10" required
                     value="<?= esc(old('telefono')) ?>" inputmode="numeric" pattern="^\d{10}$" autocomplete="tel"
                     placeholder="10 dígitos">
            </div>
            <div class="invalid-feedback">Ingresa 10 dígitos.</div>
          </div>
        </div>

        <!-- Padres y tutor -->
        <div class="section-title mt-2"><i class="bi bi-people"></i> Padres y tutor</div>
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label for="nombre_padre" class="form-label">Nombre del Padre</label>
            <input type="text" name="nombre_padre" id="nombre_padre" class="form-control"
                   value="<?= esc(old('nombre_padre')) ?>" data-upper="1"
                   pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{0,60}$" placeholder="OPCIONAL">
          </div>
          <div class="col-md-4">
            <label for="nombre_madre" class="form-label">Nombre de la Madre</label>
            <input type="text" name="nombre_madre" id="nombre_madre" class="form-control"
                   value="<?= esc(old('nombre_madre')) ?>" data-upper="1"
                   pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{0,60}$" placeholder="OPCIONAL">
          </div>
          <div class="col-md-4">
            <label for="tutor" class="form-label">Tutor</label>
            <input type="text" name="tutor" id="tutor" class="form-control"
                   value="<?= esc(old('tutor')) ?>" data-upper="1"
                   pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{0,60}$" placeholder="OPCIONAL">
          </div>
        </div>

        <!-- Estado civil, ocupación, escolaridad -->
        <div class="section-title mt-2"><i class="bi bi-mortarboard"></i> Escolaridad y otros</div>
        <div class="row g-3 mb-3">
          <div class="col-md-3">
            <label for="estado_civil" class="form-label required">Estado Civil</label>
            <select name="estado_civil" id="estado_civil" class="form-select" required data-upper="1">
              <option value="">Seleccione...</option>
              <?php
                $ec = old('estado_civil');
                foreach (['SOLTERO','CASADO','VIUDO','DIVORCIADO','SEPARADO'] as $opt) {
                  $sel = $ec === $opt ? 'selected' : '';
                  echo "<option value=\"$opt\" $sel>$opt</option>";
                }
              ?>
            </select>
            <div class="invalid-feedback">Selecciona estado civil.</div>
          </div>
          <div class="col-md-3">
            <label for="ocupacion" class="form-label">Ocupación</label>
            <input type="text" name="ocupacion" id="ocupacion" class="form-control"
                   value="<?= esc(old('ocupacion')) ?>" data-upper="1" autocomplete="organization-title"
                   placeholder="OPCIONAL">
          </div>
          <div class="col-md-3">
            <label for="sabe_leer" class="form-label">Sabe Leer y escribir</label>
            <select name="sabe_leer" id="sabe_leer" class="form-select" data-upper="1">
              <?php $sl = old('sabe_leer', 'SI'); ?>
              <option value="SI" <?= $sl==='SI'?'selected':''; ?>>SI</option>
              <option value="NO" <?= $sl==='NO'?'selected':''; ?>>NO</option>
            </select>
          </div>
          <div class="col-md-3">
            <label for="nivel_escolar" class="form-label">Nivel Escolar</label>
            <select name="nivel_escolar" id="nivel_escolar" class="form-select" data-upper="1">
              <?php
                $ne = old('nivel_escolar');
                $niveles = ['PRIMARIA','SECUNDARIA','BACHILLERATO','EDUCACION SUPERIOR','SIN ESTUDIOS'];
                echo '<option value="">Seleccione...</option>';
                foreach ($niveles as $opt) {
                  $sel = $ne === $opt ? 'selected' : '';
                  echo "<option value=\"$opt\" $sel>$opt</option>";
                }
              ?>
            </select>
          </div>
        </div>

        <!-- Grado escolar, nivel_terminado, bola y matrícula -->
        <div class="row g-3 mb-3">
          <div class="col-md-2">
            <label for="grado_escolar" class="form-label">Grado Escolar</label>
            <input type="number" name="grado_escolar" id="grado_escolar" class="form-control"
                   value="<?= esc(old('grado_escolar')) ?>" min="0" max="12" step="1" placeholder="0-12">
          </div>

          <div class="col-md-2">
            <label for="nivel_terminado" class="form-label w-100 text-center">Nivel Terminado</label>
            <!-- Envía 0 si no está marcado -->
            <input type="hidden" name="nivel_terminado" value="0">
            <div class="d-flex justify-content-center">
              <div class="form-check mt-1">
                <input
                  class="form-check-input"
                  type="checkbox"
                  id="nivel_terminado"
                  name="nivel_terminado"
                  value="1"
                  <?= (string)(old('nivel_terminado')) === '1' ? 'checked' : '' ?>
                >
                <label class="form-check-label ms-1" for="nivel_terminado"></label>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <label for="bola" class="form-label">Bola</label>
            <select name="bola" id="bola" class="form-select" data-upper="1">
              <?php $bola = old('bola','NEGRA'); ?>
              <option value="NEGRA" <?= $bola==='NEGRA'?'selected':''; ?>>Negra</option>
              <option value="BLANCA" <?= $bola==='BLANCA'?'selected':''; ?>>Blanca</option>
            </select>
          </div>

          <!-- MATRÍCULA (readonly, viene del controlador) -->
          <div class="col-md-4">
            <label for="matricula" class="form-label">Matrícula</label>
            <input type="text" id="matricula" name="matricula" class="form-control" readonly
                   value="<?= esc(old('matricula', $matricula ?? '')) ?>">
            <div class="form-text"></div>
          </div>
        </div>

        <!-- Domicilio -->
        <div class="section-title mt-2"><i class="bi bi-geo"></i> Domicilio</div>
        <div class="row g-3 mb-3">
          <div class="col-md-3">
            <label for="calle" class="form-label required">Calle</label>
            <select name="calle" id="calle" class="form-select" required>
              <option value="">Seleccione...</option>
              <?php $calleSel = old('calle'); foreach($calles as $c): ?>
                <option value="<?= esc($c['id']); ?>" <?= ($calleSel==$c['id']?'selected':'') ?>>
                  <?= esc($c['nombre']); ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Selecciona una calle.</div>
          </div>

          <div class="col-md-3">
            <label for="calle_andador" class="form-label">Tipo de Vialidad</label>
            <select name="calle_andador" id="calle_andador" class="form-select" data-upper="1">
              <?php $ca = old('calle_andador','CALLE'); ?>
              <option value="CALLE"   <?= $ca==='CALLE'?'selected':''; ?>>Calle</option>
              <option value="ANDADOR" <?= $ca==='ANDADOR'?'selected':''; ?>>Andador</option>
            </select>
          </div>

          <div class="col-md-3">
            <label for="numero" class="form-label">Número</label>
            <input type="text" name="numero" id="numero" class="form-control"
                   value="<?= esc(old('numero')) ?>" inputmode="numeric" pattern="^[0-9]{1,6}$" autocomplete="address-line1"
                   placeholder="Ejem: 123">
            <div class="invalid-feedback">Número inválido (1–6 dígitos).</div>
          </div>

          <div class="col-md-3">
            <label for="numero_interior" class="form-label">Número Interior</label>
            <input type="text" name="numero_interior" id="numero_interior" class="form-control"
                   value="<?= esc(old('numero_interior')) ?>" pattern="^[A-Z0-9\-]{0,10}$" data-upper="1" autocomplete="address-line2"
                   placeholder="OPCIONAL">
            <div class="invalid-feedback">Máx. 10 caracteres alfanuméricos.</div>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-3">
            <label for="colonia" class="form-label required">Colonia</label>
            <select name="colonia" id="colonia" class="form-select" required>
              <option value="">Seleccione...</option>
              <?php $colSel = old('colonia'); foreach($colonias as $col): ?>
                <option value="<?= esc($col['id']); ?>" <?= ($colSel==$col['id']?'selected':'') ?>>
                  <?= esc($col['nombre']); ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Selecciona una colonia.</div>
          </div>

          <div class="col-md-3">
            <label for="colonia_fracc" class="form-label">Tipo</label>
            <select name="colonia_fracc" id="colonia_fracc" class="form-select" data-upper="1">
              <?php $cf = old('colonia_fracc'); ?>
              <option value="COLONIA"          <?= $cf==='COLONIA'?'selected':''; ?>>Colonia</option>
              <option value="FRACCIONAMIENTO"  <?= $cf==='FRACCIONAMIENTO'?'selected':''; ?>>Fraccionamiento</option>
              <option value="RESIDENCIAL"      <?= $cf==='RESIDENCIAL'?'selected':''; ?>>Residencial</option>
            </select>
          </div>

          <div class="col-md-6">
            <label for="fecha_emision" class="form-label">Fecha de Emisión</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
              <input type="date" name="fecha_emision" id="fecha_emision" class="form-control"
                     value="<?= esc(old('fecha_emision', date('Y-m-d'))) ?>" readonly>
            </div>
            <div class="form-text">La fecha se confirmará en el servidor.</div>
          </div>
        </div>

        <!-- Acciones -->
        <div class="actions-sticky">
          <a href="<?= base_url('conscriptos'); ?>" class="btn btn-danger">
            <i class="bi bi-x-circle"></i> Cancelar
          </a>
          <button type="submit" class="btn btn-success" id="btn-guardar">
            <i class="bi bi-check2-circle me-1"></i> Guardar Conscripto
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS bundle (para tooltips, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
(function () {
  // Tooltips
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el=>{
    new bootstrap.Tooltip(el);
  });

  // Validación Bootstrap + anti doble envío
  const form = document.querySelector('form.needs-validation');
  const btn  = document.getElementById('btn-guardar');
  form.addEventListener('submit', function (e) {
    if (!form.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
    else { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Guardando...'; }
    form.classList.add('was-validated');
  });

  // Uppercase real
  document.querySelectorAll('[data-upper="1"]').forEach(el=>{
    el.addEventListener('input', ()=>{ el.value = el.value.toUpperCase(); });
  });

  // +18 años y sincronizar CLASE (año)
  const fn    = document.getElementById('fecha_nacimiento');
  const clase = document.getElementById('clase');
  if (fn) {
    const today = new Date();
    const max = new Date(today.getFullYear()-18, today.getMonth(), today.getDate());
    fn.max = max.toISOString().slice(0,10);

    const syncClase = () => {
      if (!fn.value) { if (clase) clase.value = ''; return; }
      const d = new Date(fn.value + 'T00:00:00');
      if (!isNaN(d)) { if (clase) clase.value = String(d.getFullYear()); }
      else { if (clase) clase.value = ''; }
    };

    fn.addEventListener('change', ()=>{
      if (fn.value && fn.value > fn.max) { fn.setCustomValidity('Debes ser mayor de 18 años'); }
      else { fn.setCustomValidity(''); }
      syncClase();
    }, {passive:true});

    // Inicial
    syncClase();
  }

  // Tel solo números (máx. 10)
  const tel = document.getElementById('telefono');
  if (tel) { tel.addEventListener('input', ()=>{ tel.value = tel.value.replace(/\D+/g,'').slice(0,10); }); }
})();
</script>

</body>
</html>
