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
  
 <!-- Navbar Mejorada -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4 px-0">
  <div class="container-fluid px-0 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      
      <!-- Título -->
      <a class="navbar-brand d-flex align-items-center m-0" href="#">
        <i class="bi bi-shield-check me-2"></i>
        <span>Panel de Control</span>
      </a>
    </div>

    <!-- Perfil -->
    <div class="d-flex align-items-center">
      <button class="profile-btn" data-bs-toggle="modal" data-bs-target="#profileModal">
        <div class="profile-avatar" id="navbarAvatar">
          <span id="navbarAvatarInitial"><?= strtoupper(substr(session('nombre'), 0, 1)); ?></span>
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

  <!-- Modal de Perfil -->
  <div class="modal fade modal-profile" id="profileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Perfil de Usuario</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="profile-info">
            <div class="profile-avatar-large" id="modalAvatar">
              <span id="modalAvatarInitial"><?= strtoupper(substr(session('nombre'), 0, 1)); ?></span>
              <?php if (session('ruta')): ?>
                <img id="modalAvatarImg" src="<?= base_url('img/perfiles/' . session('ruta')) ?>" alt="Foto de perfil">
              <?php else: ?>
                <img id="modalAvatarImg" src="" alt="Foto de perfil" style="display: none;">
              <?php endif; ?>
              <div class="camera-icon-large" onclick="openChangePhotoModal()">
                <i class="bi bi-camera"></i>
              </div>
            </div>
           <h5 class="text-center"><?= session('usuario.nombre'); ?></h5>
            <div class="text-center">
              <span class="user-status status-<?= session('estado') ?? 'online' ?>" id="currentStatus" onclick="toggleStatusSelector()">
                <span class="status-indicator"></span>
                <?php
                $estado = session('estado') ?? 'online';
                $estados = [
                  'online' => 'En línea',
                  'offline' => 'Desconectado',
                  'busy' => 'Ocupado',
                  'away' => 'Ausente'
                ];
                echo $estados[$estado] ?? 'En línea';
                ?>
              </span>
              
              <!-- Selector de estado -->
              <div class="status-selector" id="statusSelector">
                <div class="status-option status-online" onclick="changeStatus('online', 'En línea')">
                  <span class="status-indicator"></span>Conectado
                </div>
                <div class="status-option status-offline" onclick="changeStatus('offline', 'Desconectado')">
                  <span class="status-indicator"></span>Desconectado
                </div>
                <div class="status-option status-busy" onclick="changeStatus('busy', 'Ocupado')">
                  <span class="status-indicator"></span>Ocupado
                </div>
                <div class="status-option status-away" onclick="changeStatus('away', 'Ausente')">
                  <span class="status-indicator"></span>Ausente
                </div>
              </div>
            </div>
          </div>
           <div class="profile-detail">
          <div class="profile-detail-label">Nombre completo</div>
          <div class="profile-detail-value"><?= session('usuario.nombre'); ?></div>
        </div>
          
          <div class="profile-detail">
            <div class="profile-detail-label">Correo electrónico</div>
            <div class="profile-detail-value"><?= session('Correo') ? session('Correo') : 'No especificado' ?></div>
          </div>
          
          <div class="profile-detail">
            <div class="profile-detail-label">Área/Departamento</div>
            <div class="profile-detail-value"><?= session('Area') ? session('Area') : 'No especificado' ?></div>
          </div>
          
          <div class="profile-detail">
            <div class="profile-detail-label">Último acceso</div>
            <div class="profile-detail-value"><?= date('d/m/Y H:i'); ?></div>
          </div>
          
          <div class="mt-4"> 
            <a href="<?= base_url('logout'); ?>" class="btn btn-modal-logout"> 
            <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión </a> 
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para cambiar foto de perfil -->
  <div class="modal fade modal-change-photo" id="changePhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Cambiar foto de perfil</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="photo-preview" id="photoPreview">
            <span class="preview-initial"><?= strtoupper(substr(session('nombre'), 0, 1)); ?></span>
            <img id="previewImg" src="" alt="Vista previa">
          </div>
          
          <div class="photo-options">
            <div class="photo-option" onclick="document.getElementById('fileInput').click()">
              <i class="bi bi-upload"></i>
              <span>Subir foto</span>
            </div>
            <div class="photo-option" onclick="openCamera()">
              <i class="bi bi-camera"></i>
              <span>Tomar foto</span>
            </div>
          </div>
          
          <input type="file" id="fileInput" accept="image/*" class="hidden" onchange="handleFileSelect(event)">
          
          <div class="camera-container" id="cameraContainer">
            <video id="cameraVideo" autoplay playsinline></video>
            <div class="camera-controls">
              <button class="btn btn-primary" onclick="capturePhoto()">Capturar foto</button>
              <button class="btn btn-secondary" onclick="closeCamera()">Cancelar</button>
            </div>
          </div>
          
          <div class="d-flex justify-content-center mt-3">
            <button id="savePhotoBtn" class="btn btn-primary" onclick="savePhoto()" disabled>Guardar foto</button>
          </div>
        </div>
      </div>
    </div>
  </div>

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
      <!-- Botón Catálogo -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="dashboard-card card-success">
          <a href="<?= site_url('catalogo'); ?>" class="btn-card text-center">
            <i class="bi bi-collection"></i>
            <span>Catálogo</span>
          </a>
        </div>
      </div>

      <!-- Lista de Conscriptos -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="dashboard-card card-warning">
          <a href="<?= base_url('conscriptos'); ?>" class="btn-card text-center">
            <i class="bi bi-list-ul"></i>
            <span>Lista de Conscriptos</span>
          </a>
        </div>
      </div>
    </div>
  </div>

 <footer class="footer text-light py-4 mt-5">
    <div class="container text-center">
      <p class="mb-0">Dolores &copy; <?= date('Y'); ?></p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

 <script>

const BASE = "<?= base_url() ?>";
// Inyecta el token CSRF del backend (debes tener CSRF activado en CI4)
const CSRF = {
  name: "<?= csrf_token() ?>",
  hash: "<?= csrf_hash() ?>",
};

document.addEventListener('DOMContentLoaded', function() {
  loadProfileData();
  setupEventListeners();
});

/* -------------------------
   Utilidad para fetch seguro (maneja JSON/redirect/errores)
-------------------------- */
async function fetchJSON(url, options = {}) {
  const resp = await fetch(url, options);
  const ct = resp.headers.get('content-type') || '';
  // Si nos redirigió al login o devolvió HTML -> sesión expirada
  if (!ct.includes('application/json')) {
    throw new Error('SESSION_EXPIRED');
  }
  const data = await resp.json();
  return { ok: resp.ok, data };
}

/* -------------------------
   Eventos globales
-------------------------- */
function setupEventListeners() {
  document.addEventListener('click', function(event) {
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

/* -------------------------
   Cargar datos de perfil (estado + foto)
-------------------------- */
async function loadProfileData() {
  try {
    const { data } = await fetchJSON(BASE + '/panel2/get-profile-data', {
      credentials: "same-origin"
    });

    // Foto (ruta relativa guardada en BD, ej: img/perfiles/archivo.jpg)
    if (data.ruta) {
      updateProfilePhotos(BASE + '/' + data.ruta);
    } else {
      updateProfilePhotos(null);
    }

    // Estado
    if (data.estado) {
      updateStatusDisplay(data.estado, data.estado_texto);
    }
  } catch (error) {
    if (error.message === 'SESSION_EXPIRED') {
      alert('Tu sesión expiró. Vuelve a iniciar sesión.');
      location.replace(BASE + '/auth');
      return;
    }
    console.error('Error cargando datos del perfil:', error);
  }
}

/* -------------------------
   Cambiar estado
-------------------------- */
function toggleStatusSelector() {
  const selector = document.getElementById('statusSelector');
  if (!selector) return;
  selector.style.display = selector.style.display === 'block' ? 'none' : 'block';
}

async function changeStatus(status, text) {
  try {
    const formData = new FormData();
    formData.append('status', status);
    // Agrega CSRF
    formData.append(CSRF.name, CSRF.hash);

    const { data } = await fetchJSON(BASE + '/panel2/update-profile', {
      method: 'POST',
      body: formData,
      credentials: "same-origin"
    });

    if (data.success) {
      updateStatusDisplay(status, text);
      const sel = document.getElementById('statusSelector');
      if (sel) sel.style.display = 'none';
      // refresca el hash CSRF si lo devuelves (opcional)
      if (data[CSRF.name]) CSRF.hash = data[CSRF.name];
    } else {
      alert('Error al actualizar el estado: ' + (data.message || ''));
    }
  } catch (error) {
    if (error.message === 'SESSION_EXPIRED') {
      alert('Tu sesión expiró. Vuelve a iniciar sesión.');
      location.replace(BASE + '/auth');
      return;
    }
    console.error('Error actualizando estado:', error);
    alert('Error al actualizar el estado');
  }
}

function updateStatusDisplay(status, text) {
  const currentStatus = document.getElementById('currentStatus');
  if (!currentStatus) return;

  currentStatus.classList.remove('status-online', 'status-offline', 'status-busy', 'status-away');
  currentStatus.classList.add('status-' + status);
  currentStatus.innerHTML = '<span class="status-indicator"></span>' + text;
}

/* -------------------------
   Manejo de foto de perfil
-------------------------- */
function openChangePhotoModal() {
  const profileModal = bootstrap.Modal.getInstance(document.getElementById('profileModal'));
  if (profileModal) profileModal.hide();
  
  const changePhotoModal = new bootstrap.Modal(document.getElementById('changePhotoModal'));
  changePhotoModal.show();
  
  const fi = document.getElementById('fileInput');
  const btn = document.getElementById('savePhotoBtn');
  const prev = document.getElementById('previewImg');

  if (fi) fi.value = '';
  if (btn) btn.disabled = true;
  const init = document.querySelector('.preview-initial');
  if (init) init.style.display = 'flex';
  if (prev) prev.style.display = 'none';
}

function handleFileSelect(event) {
  const file = event.target.files[0];
  if (file && file.type.match('image.*')) {
    const reader = new FileReader();
    reader.onload = function(e) {
      showPreview(e.target.result);
      const btn = document.getElementById('savePhotoBtn');
      if (btn) btn.disabled = false;
    };
    reader.readAsDataURL(file);
  }
}

function openCamera() {
  document.querySelector('.photo-options')?.style?.setProperty('display','none');
  document.getElementById('cameraContainer')?.style?.setProperty('display','flex');
  
  navigator.mediaDevices.getUserMedia({ video: true, audio: false })
    .then(function(stream) {
      const video = document.getElementById('cameraVideo');
      if (!video) return;
      video.srcObject = stream;
      video.style.display = 'block';
    })
    .catch(function(err) {
      console.error("Error al acceder a la cámara: ", err);
      alert("No se pudo acceder a la cámara. Asegúrate de permitir el acceso.");
      closeCamera();
    });
}

function closeCamera() {
  const video = document.getElementById('cameraVideo');
  if (!video) return;
  const stream = video.srcObject;
  if (stream) {
    stream.getTracks().forEach(track => track.stop());
    video.srcObject = null;
  }
  document.getElementById('cameraContainer')?.style?.setProperty('display','none');
  document.querySelector('.photo-options')?.style?.setProperty('display','flex');
}

function capturePhoto() {
  const video = document.getElementById('cameraVideo');
  if (!video) return;

  const canvas = document.createElement('canvas');
  const context = canvas.getContext('2d');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  context.drawImage(video, 0, 0, canvas.width, canvas.height);
  
  showPreview(canvas.toDataURL('image/png'));
  const btn = document.getElementById('savePhotoBtn');
  if (btn) btn.disabled = false;
  closeCamera();
}

function showPreview(imageData) {
  const init = document.querySelector('.preview-initial');
  if (init) init.style.display = 'none';
  const previewImg = document.getElementById('previewImg');
  if (!previewImg) return;
  previewImg.src = imageData;
  previewImg.style.display = 'block';
}

async function savePhoto() {
  const previewImg = document.getElementById('previewImg');
  if (!previewImg || !previewImg.src) {
    alert('Primero debes seleccionar o capturar una foto');
    return;
  }
  
  try {
    // Convierte la dataURL a blob
    const response = await fetch(previewImg.src);
    const blob = await response.blob();
    
    const formData = new FormData();
    formData.append('foto_perfil', blob, 'profile_photo.jpg');
    // Agrega CSRF
    formData.append(CSRF.name, CSRF.hash);
    
    const { data } = await fetchJSON(BASE + '/panel2/update-profile', {
      method: 'POST',
      body: formData,
      credentials: "same-origin"
    });
    
    if (data.success) {
      // refrescar UI
      await loadProfileData();
      const changePhotoModal = bootstrap.Modal.getInstance(document.getElementById('changePhotoModal'));
      if (changePhotoModal) changePhotoModal.hide();
      alert('Foto de perfil actualizada correctamente');
      // refresca hash CSRF si lo devuelves (opcional)
      if (data[CSRF.name]) CSRF.hash = data[CSRF.name];
    } else {
      alert('Error al guardar la foto: ' + (data.message || ''));
    }
  } catch (error) {
    if (error.message === 'SESSION_EXPIRED') {
      alert('Tu sesión expiró. Vuelve a iniciar sesión.');
      location.replace(BASE + '/auth');
      return;
    }
    console.error('Error guardando foto:', error);
    alert('Error al guardar la foto');
  }
}

function updateProfilePhotos(photoUrl) {
  // Avatar en navbar
  const navbarAvatarImg = document.getElementById('navbarAvatarImg');
  const navbarAvatarInitial = document.getElementById('navbarAvatarInitial');
  
  if (navbarAvatarImg && navbarAvatarInitial) {
    if (photoUrl) {
      navbarAvatarImg.src = photoUrl;
      navbarAvatarImg.style.display = 'block';
      navbarAvatarInitial.style.display = 'none';
    } else {
      navbarAvatarImg.style.display = 'none';
      navbarAvatarInitial.style.display = 'flex';
    }
  }
  
  // Avatar en modal
  const modalAvatarImg = document.getElementById('modalAvatarImg');
  const modalAvatarInitial = document.getElementById('modalAvatarInitial');
  
  if (modalAvatarImg && modalAvatarInitial) {
    if (photoUrl) {
      modalAvatarImg.src = photoUrl;
      modalAvatarImg.style.display = 'block';
      modalAvatarInitial.style.display = 'none';
    } else {
      modalAvatarImg.style.display = 'none';
      modalAvatarInitial.style.display = 'flex';
    }
  }
}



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