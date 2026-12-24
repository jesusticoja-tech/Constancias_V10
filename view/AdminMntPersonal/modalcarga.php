<style>
    .modal-custom-radius { border-radius: 16px; }

    /* Contenedor de Arrastre e Importación (Drop Zone) */
    .excel-drop-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        background-color: #f8fafc;
        padding: 3rem 1.5rem;
        text-align: center;
        position: relative;
        transition: all 0.3s ease-in-out;
        cursor: pointer;
        overflow: hidden;
    }
    .excel-drop-zone:hover, .excel-drop-zone:focus-within { border-color: #10b981; background-color: #f0fdf4; }
    .excel-drop-zone.dragover { border-color: #059669; background-color: #d1fae5; transform: scale(1.02); }
    .excel-drop-zone.error { border-color: #ef4444; background-color: #fef2f2; }

    .excel-drop-zone .drop-icon { font-size: 3.5rem; color: #10b981; margin-bottom: 1rem; transition: transform 0.3s ease, color 0.3s ease; }
    .excel-drop-zone:hover .drop-icon, .excel-drop-zone.dragover .drop-icon { transform: translateY(-8px) scale(1.1); }
    .excel-drop-zone.error .drop-icon { color: #ef4444; }

    .excel-drop-zone input[type="file"] { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 10; }

    /* Panel informativo de estructura requerida */
    .alert-excel-instructions { background-color: #f0f7ff; border-left: 4px solid #005c97; border-radius: 0 8px 8px 0; padding: 15px 20px; }
    .columns-badge-container { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
    .badge-column { background-color: #e0f2fe; color: #0369a1; font-weight: 600; font-size: 0.75rem; padding: 5px 12px; border-radius: 6px; border: 1px solid #bae6fd; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }

    /* Animación de entrada para los mensajes */
    .fade-in-up { animation: fadeInUp 0.4s ease forwards; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div id="modalcarga" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                    <i class="fa fa-file-excel-o mr-2"></i> Importación Masiva de Personal
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close" id="btnCloseCargaX">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-section-title">
                    <i class="fa fa-list-alt mr-2"></i> 1. Estructura y Carga de Archivo Excel
                </div>
                
                <div class="alert-excel-instructions mb-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <h6 class="font-weight-bold text-dark small text-uppercase mb-2">
                                <i class="fa fa-info-circle mr-1 text-primary"></i> Requisitos Obligatorios del Archivo
                            </h6>
                            <p class="text-muted small mb-2">Para asegurar una correcta migración, el documento Excel (.xlsx) debe contener la información distribuida estrictamente en las siguientes columnas:</p>
                        </div>
                        <a href="../../public/templates/Plantilla_Personal.xlsx" download="Plantilla_Personal_SJL.xlsx" class="btn btn-sm btn-outline-primary font-weight-bold rounded-pill shadow-sm mt-2 mt-sm-0">
                            <i class="fa fa-download mr-1"></i> Descargar Plantilla
                        </a>
                    </div>
                    
                    <div class="columns-badge-container">
                        <span class="badge-column">1. DNI</span>
                        <span class="badge-column">2. Apellidos y Nombres</span>
                        <span class="badge-column">3. ID Unidad</span>
                        <span class="badge-column">4. ID Fnc.</span>
                        <span class="badge-column">5. ID Serv.</span>
                        <span class="badge-column">6. ID Mod.</span>
                        <span class="badge-column">7. ID Cargo</span>
                        <span class="badge-column">8. Sexo</span>
                        <span class="badge-column">9. Nacimiento</span>
                        <span class="badge-column">10. Celular</span>
                        <span class="badge-column">11. Teléfono</span>
                        <span class="badge-column">12. Correo</span>
                    </div>
                </div>

                <div class="col-lg-12 px-0">
                    <form enctype="multipart/form-data" autocomplete="off" id="formImportarMasivo">
                        <div class="excel-drop-zone shadow-sm" id="dropZoneContainer">
                            <i class="fa fa-cloud-upload drop-icon" id="dropIcon"></i>
                            <h5 class="font-weight-bold text-dark mb-1" id="dropTitle">Arrastra tu plantilla Excel aquí</h5>
                            <p class="text-muted small mb-3" id="dropSubtitle">o haz clic para explorar tus archivos locales (.xls, .xlsx)</p>
                            <span class="btn btn-sm btn-success font-weight-bold rounded-pill px-4 shadow-sm" id="btnSelectFile">
                                <i class="fa fa-search mr-2"></i> Seleccionar Archivo
                            </span>
                            
                            <input id="upload" type="file" name="files[]" accept=".xlsx, .xls">
                        </div>
                    </form>
                    
                    <!-- Contenedores de Feedback y Progreso -->
                    <div id="file-name-container" class="text-center mt-3 font-weight-bold text-success small fade-in-up" style="display: none;">
                        <i class="fa fa-check-circle mr-1"></i> Archivo validado: <span id="fileNameText" class="text-dark"></span>
                    </div>
                    
                    <!-- NUEVA BARRA DE PROGRESO -->
                    <div id="progress-container" class="mt-3 fade-in-up" style="display: none;">
                        <div class="d-flex justify-content-between mb-1 px-1">
                            <span class="text-muted small font-weight-bold" id="progress-status">Procesando registros...</span>
                            <span class="text-primary small font-weight-bold" id="progress-text">0%</span>
                        </div>
                        <div class="progress shadow-sm" style="height: 12px; border-radius: 8px;">
                            <div id="progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    
                    <div id="file-error-container" class="text-center mt-3 font-weight-bold text-danger small fade-in-up" style="display: none;">
                        <i class="fa fa-exclamation-triangle mr-1"></i> Archivo no válido. Por favor, suba un documento Excel (.xls, .xlsx).
                    </div>
                </div>

            </div>

            <div class="modal-footer bg-light border-top-0">
                <button type="button" id="btnCancelarCarga" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                    <i class="fa fa-times mr-2"></i> Cancelar
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const fileInput = document.getElementById('upload');
        const dropZone = document.getElementById('dropZoneContainer');
        const dropIcon = document.getElementById('dropIcon');
        const btnSelectFile = document.getElementById('btnSelectFile');
        const dropTitle = document.getElementById('dropTitle');
        const successContainer = document.getElementById('file-name-container');
        const errorContainer = document.getElementById('file-error-container');
        const fileNameText = document.getElementById('fileNameText');

        function resetDropZone() {
            dropZone.classList.remove('dragover', 'error');
            dropIcon.className = 'fa fa-cloud-upload drop-icon';
            dropTitle.innerText = 'Arrastra tu plantilla Excel aquí';
            successContainer.style.display = 'none';
            errorContainer.style.display = 'none';
            $('#progress-container').hide();
        }

        fileInput.addEventListener('dragenter', function(e) { resetDropZone(); dropZone.classList.add('dragover'); dropTitle.innerText = '¡Suelta el archivo aquí!'; });
        fileInput.addEventListener('dragleave', function(e) { dropZone.classList.remove('dragover'); dropTitle.innerText = 'Arrastra tu plantilla Excel aquí'; });
        fileInput.addEventListener('drop', function(e) { dropZone.classList.remove('dragover'); });

        fileInput.addEventListener('change', function(e) {
            resetDropZone();
            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                const validExtensions = ['xls', 'xlsx'];
                const fileExtension = file.name.split('.').pop().toLowerCase();

                if (validExtensions.includes(fileExtension)) {
                    dropIcon.className = 'fa fa-file-excel-o drop-icon';
                    dropTitle.innerText = 'Importando datos...';
                    fileNameText.innerText = file.name;
                    successContainer.style.display = 'block';
                    btnSelectFile.style.display = 'none';
                } else {
                    dropZone.classList.add('error');
                    dropIcon.className = 'fa fa-times-circle drop-icon';
                    dropTitle.innerText = 'Formato incorrecto';
                    errorContainer.style.display = 'block';
                    this.value = null; 
                }
            }
        });

        $('#modalcarga').on('hidden.bs.modal', function () {
            fileInput.value = null;
            resetDropZone();
            btnSelectFile.style.display = 'inline-block';
        });
    });
</script>