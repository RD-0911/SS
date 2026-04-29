<!-- Modal EDITAR Conscripto -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width:80%; height:80%;">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="height:100%;">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">
          <i class="bi bi-pencil-square me-2"></i> Editar Conscripto
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body bg-light" style="height:calc(100% - 60px); overflow-y:auto;">
        
        <!-- Card con resumen -->
        <div id="cardResumen" class="mb-3 d-none">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title text-primary mb-2" id="resumenNombre"></h5>
              <p class="card-text mb-1"><b>CURP:</b> <span id="resumenCurp"></span></p>
              <p class="card-text mb-1"><b>Teléfono:</b> <span id="resumenTelefono"></span></p>
              <p class="card-text mb-0"><b>Colonia:</b> <span id="resumenColonia"></span></p>
            </div>
          </div>
        </div>

        <!-- Formulario compartido -->
        <?php 
          // Para edición, se espera que el controlador envíe $c con datos del conscripto
          echo $this->include('partials/form_conscriptos'); 
        ?>
      </div>
    </div>
  </div>
</div>
