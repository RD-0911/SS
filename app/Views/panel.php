<!DOCTYPE html> 
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Principal</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- css -->
  <link rel="stylesheet" href="<?= base_url('css/panel.css') ?>">
</head>
<body class="bg-light">
  
 <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4 px-0">
  <div class="container-fluid px-0 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <a class="navbar-brand d-flex align-items-center m-0" href="#">
        <i class="bi bi-shield-check me-2"></i>
        <span>Panel de Control</span>
      </a>
    </div>

    <!-- Perfil -->
    <div class="d-flex align-items-center">
      <button class="profile-btn" data-bs-toggle="modal" data-bs-target="#profileModal">
        <div class="profile-avatar" id="navbarAvatar">
          <span id="navbarAvatarInitial"><?= strtoupper(substr(session('usuario.nombre'), 0, 1)); ?></span>
          <img id="navbarAvatarImg" src="" alt="Foto de perfil">
          <div class="camera-icon" onclick="event.stopPropagation(); openChangePhotoModal();">
            <i class="bi bi-camera"></i>
          </div>
        </div>
        <span class="d-none d-md-inline">Bienvenido <?= session('usuario.nombre'); ?></span>
      </button>
    </div>
  </div>
</nav>

<!-- Contenido principal -->
<div class="container py-5">
  <h1 class="text-center page-title">Panel Principal</h1>
  
  <div class="welcome-container mb-5">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h3>Bienvenido al Sistema</h3>
        <p class="text-muted">Selecciona una de las opciones para gestionar los diferentes módulos del sistema.</p>
      </div>
      <div class="col-md-4 text-md-end">
        <div class="bg-light rounded p-3 d-inline-block">
          <small class="text-muted">Último acceso:</small>
          <div class="fw-bold"><?= date('d/m/Y H:i'); ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 justify-content-center">

    <!-- Botón Usuarios (solo tipo 1) -->
    <?php if (session('usuario.tipo') == 1): ?>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="dashboard-card card-primary">
        <a href="<?= base_url('home'); ?>" class="btn-card text-center">
          <i class="bi bi-people"></i>
          <span>Usuarios</span>
        </a>
      </div>
    </div>
    <?php endif; ?>

    <!-- Botón Catálogo (tipo 1 y 2) -->
    <?php if (in_array(session('usuario.tipo'), [1, 2])): ?>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="dashboard-card card-success">
        <a href="<?= site_url('catalogo'); ?>" class="btn-card text-center">
          <i class="bi bi-collection"></i>
          <span>Catálogo</span>
        </a>
      </div>
    </div>
    <?php endif; ?>

    <!-- Lista de Conscriptos (tipo 1 y 2) -->
    <?php if (in_array(session('usuario.tipo'), [1, 2])): ?>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="dashboard-card card-warning">
        <a href="<?= base_url('conscriptos'); ?>" class="btn-card text-center">
          <i class="bi bi-list-ul"></i>
          <span>Lista de Conscriptos</span>
        </a>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>

<footer class="footer text-light py-4 mt-5">
  <div class="container text-center">
    <p class="mb-0">Dolores &copy; <?= date('Y'); ?></p>
  </div>
</footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   <!-- scrip cache -->
  <script src="<?= base_url('js/guard.js') ?>"></script>
  <script>

    //bloqueo de teclas

(function () {
  // Empuja un estado ficticio al historial
  history.pushState(null, "", location.href);

  // Si el usuario intenta regresar, volvemos a empujar el estado
  window.addEventListener("popstate", function () {
    history.pushState(null, "", location.href);
    //  Si quieres mostrar un aviso:
   //alert("No puedes regresar desde el panel");
  });
})();



const BASE = "<?= base_url() ?>";
const CSRF = { name: "<?= csrf_token() ?>", hash: "<?= csrf_hash() ?>" };

document.addEventListener('DOMContentLoaded', () => {
  loadProfileData();
  setupEventListeners();
});

/* Utilidad: fetch que valida JSON / sesión expirada */
async function fetchJSON(url, options = {}) {
  const resp = await fetch(url, options);
  const ct = resp.headers.get('content-type') || '';
  if (!ct.includes('application/json')) throw new Error('SESSION_EXPIRED');
  const data = await resp.json();
  return { ok: resp.ok, data };
}

/* Eventos globales (cerrar selector de estado al click fuera) */
function setupEventListeners() {
  document.addEventListener('click', (event) => {
    const statusSelector = document.getElementById('statusSelector');
    const currentStatus = document.getElementById('currentStatus');
    if (!statusSelector || !currentStatus) return;
    if (statusSelector.style.display === 'block' &&
        !statusSelector.contains(event.target) &&
        !currentStatus.contains(event.target)) {
      statusSelector.style.display = 'none';
    }
  });
}

/* Cargar datos (foto + estado) */
async function loadProfileData() {
  try {
    const { data } = await fetchJSON(BASE + '/panel/get-profile-data', { credentials: 'same-origin' });

    // Foto
    if (data.ruta) updateProfilePhotos(BASE + '/' + data.ruta);
    else updateProfilePhotos(null);

    // Estado
    if (data.estado) updateStatusDisplay(data.estado, data.estado_texto);

    // Refresca CSRF si viene
    if (data['<?= csrf_token() ?>']) CSRF.hash = data['<?= csrf_token() ?>'];

  } catch (err) {
    if (err.message === 'SESSION_EXPIRED') {
      alert('Tu sesión expiró. Vuelve a iniciar sesión.');
      location.replace(BASE + '/auth');
      return;
    }
    console.error('Error cargando perfil:', err);
  }
}

/* Estado */
function toggleStatusSelector() {
  const s = document.getElementById('statusSelector');
  if (s) s.style.display = (s.style.display === 'block' ? 'none' : 'block');
}

async function changeStatus(status, text) {
  try {
    const fd = new FormData();
    fd.append('status', status);
    fd.append(CSRF.name, CSRF.hash);

    const { data } = await fetchJSON(BASE + '/panel/update-profile', {
      method: 'POST', body: fd, credentials: 'same-origin'
    });

    if (data.success) {
      updateStatusDisplay(status, text);
      const sel = document.getElementById('statusSelector'); if (sel) sel.style.display = 'none';
      if (data[CSRF.name]) CSRF.hash = data[CSRF.name];
    } else {
      alert('Error al actualizar el estado: ' + (data.message || ''));
    }
  } catch (err) {
    if (err.message === 'SESSION_EXPIRED') {
      alert('Tu sesión expiró. Vuelve a iniciar sesión.');
      location.replace(BASE + '/auth');
      return;
    }
    console.error('Error actualizando estado:', err);
    alert('Error al actualizar el estado');
  }
}

function updateStatusDisplay(status, text) {
  const el = document.getElementById('currentStatus');
  if (!el) return;
  el.classList.remove('status-online','status-offline','status-busy','status-away');
  el.classList.add('status-' + status);
  el.innerHTML = '<span class="status-indicator"></span>' + text;
}

/* Foto: UI */
function openChangePhotoModal() {
  const profileModal = bootstrap.Modal.getInstance(document.getElementById('profileModal'));
  if (profileModal) profileModal.hide();
  const changePhotoModal = new bootstrap.Modal(document.getElementById('changePhotoModal'));
  changePhotoModal.show();
  document.getElementById('fileInput').value = '';
  document.getElementById('savePhotoBtn').disabled = true;
  document.querySelector('.preview-initial').style.display = 'flex';
  document.getElementById('previewImg').style.display = 'none';
}

function handleFileSelect(e) {
  const file = e.target.files[0];
  if (file && file.type.match('image.*')) {
    const reader = new FileReader();
    reader.onload = (ev) => {
      showPreview(ev.target.result);
      document.getElementById('savePhotoBtn').disabled = false;
    };
    reader.readAsDataURL(file);
  }
}

function openCamera() {
  document.querySelector('.photo-options')?.style?.setProperty('display','none');
  document.getElementById('cameraContainer')?.style?.setProperty('display','flex');
  navigator.mediaDevices.getUserMedia({ video: true, audio: false })
    .then((stream) => {
      const video = document.getElementById('cameraVideo'); if (!video) return;
      video.srcObject = stream; video.style.display = 'block';
    })
    .catch((err) => {
      console.error('No se pudo abrir cámara:', err);
      alert('No se pudo acceder a la cámara. Permite el acceso.');
      closeCamera();
    });
}

function closeCamera() {
  const video = document.getElementById('cameraVideo'); if (!video) return;
  const stream = video.srcObject; if (stream) { stream.getTracks().forEach(t => t.stop()); video.srcObject = null; }
  document.getElementById('cameraContainer')?.style?.setProperty('display','none');
  document.querySelector('.photo-options')?.style?.setProperty('display','flex');
}

function capturePhoto() {
  const video = document.getElementById('cameraVideo'); if (!video) return;
  const canvas = document.createElement('canvas');
  const ctx = canvas.getContext('2d');
  canvas.width = video.videoWidth; canvas.height = video.videoHeight;
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
  showPreview(canvas.toDataURL('image/png'));
  document.getElementById('savePhotoBtn').disabled = false;
  closeCamera();
}

function showPreview(dataUrl) {
  document.querySelector('.preview-initial').style.display = 'none';
  const img = document.getElementById('previewImg'); img.src = dataUrl; img.style.display = 'block';
}

/* Foto: guardar en servidor */
async function savePhoto() {
  const previewImg = document.getElementById('previewImg');
  if (!previewImg || !previewImg.src) {
    alert('Primero debes seleccionar o capturar una foto');
    return;
  }
  try {
    const resp = await fetch(previewImg.src);
    const blob = await resp.blob();
    const fd = new FormData();
    fd.append('foto_perfil', blob, 'profile_photo.jpg');
    fd.append(CSRF.name, CSRF.hash);

    const { data } = await fetchJSON(BASE + '/panel/update-profile', {
      method: 'POST', body: fd, credentials: 'same-origin'
    });

    if (data.success) {
      if (data[CSRF.name]) CSRF.hash = data[CSRF.name];
      await loadProfileData();
      const changePhotoModal = bootstrap.Modal.getInstance(document.getElementById('changePhotoModal'));
      if (changePhotoModal) changePhotoModal.hide();
      alert('Foto de perfil actualizada correctamente');
    } else {
      alert('Error al guardar la foto: ' + (data.message || ''));
    }
  } catch (err) {
    if (err.message === 'SESSION_EXPIRED') {
      alert('Tu sesión expiró. Vuelve a iniciar sesión.');
      location.replace(BASE + '/auth');
      return;
    }
    console.error('Error guardando foto:', err);
    alert('Error al guardar la foto');
  }
}

/* Pinta foto en navbar y modal */
function updateProfilePhotos(photoUrl) {
  const navImg = document.getElementById('navbarAvatarImg');
  const navInit = document.getElementById('navbarAvatarInitial');
  if (navImg && navInit) {
    if (photoUrl) { navImg.src = photoUrl; navImg.style.display = 'block'; navInit.style.display = 'none'; }
    else { navImg.style.display = 'none'; navInit.style.display = 'flex'; }
  }

  const modalImg = document.getElementById('modalAvatarImg');
  const modalInit = document.getElementById('modalAvatarInitial');
  if (modalImg && modalInit) {
    if (photoUrl) { modalImg.src = photoUrl; modalImg.style.display = 'block'; modalInit.style.display = 'none'; }
    else { modalImg.style.display = 'none'; modalInit.style.display = 'flex'; }
  }
}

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