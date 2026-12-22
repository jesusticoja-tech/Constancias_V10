let currentUniId = null;

$(document).ready(function() {
    cargarNivel1();

    // 1. Interceptar el formulario normal (Mantenimiento)
    $("#organigrama_form").on("submit", function(e) {
        guardarRegistro(e);
    });

    // 2. Interceptar el formulario de Carga de Excel
    $("#form_carga_excel").on("submit", function(e) {
        cargarExcel(e);
    });

    // Buscador local para Nivel 1
    $("#searchNivel1").on("keyup", function() {
        let value = $(this).val().toLowerCase();
        $("#listNivel1 .list-group-item").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Buscador local para Nivel 2
    $("#searchNivel2").on("keyup", function() {
        let value = $(this).val().toLowerCase();
        $("#listNivel2 .list-group-item").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});

// ==========================================
// 1. FUNCIONES DE CARGA (LISTADOS)
// ==========================================

function cargarNivel1() {
    $("#listNivel1").html('<div class="empty-state"><i class="fa fa-spinner fa-spin fa-2x mb-2"></i> Cargando...</div>');
    
    $.post("../../controller/organigrama.php?op=listar_padres", function(data) {
        data = JSON.parse(data);
        renderList("#listNivel1", data, 1);
        
        currentUniId = null;
        resetNivel2();
    });
}

function cargarNivel2(padre_id) {
    $("#listNivel2").html('<div class="empty-state"><i class="fa fa-spinner fa-spin fa-2x mb-2"></i> Cargando...</div>');
    $("#searchNivel2").prop("disabled", false).val('');
    
    $.post("../../controller/organigrama.php?op=listar_hijos", { padre_id: padre_id }, function(data) {
        data = JSON.parse(data);
        renderList("#listNivel2", data, 2);
    });
}

// ==========================================
// 2. RENDERIZADO Y SELECCIÓN UI
// ==========================================

function renderList(container, data, nivel) {
    let html = '';
    if(data.length === 0) {
        html = '<div class="empty-state"><i class="fa fa-folder-open-o fa-2x mb-2"></i><span>No hay registros vinculados</span></div>';
    } else {
        data.forEach(item => {
            html += `
            <div class="list-group-item" id="item_${nivel}_${item.org_id}" onclick="seleccionar(${nivel}, ${item.org_id}, this)">
                <span>${item.org_nom}</span>
                <div class="item-actions">
                    <button type="button" onclick="editar(${nivel}, ${item.org_id}); event.stopPropagation();" title="Editar"><i class="fa fa-edit text-warning"></i></button>
                    <button type="button" onclick="eliminar(${nivel}, ${item.org_id}); event.stopPropagation();" title="Eliminar"><i class="fa fa-trash text-danger"></i></button>
                </div>
            </div>`;
        });
    }
    $(container).html(html);
}

function seleccionar(nivel, id, element) {
    $(element).siblings().removeClass('active');
    $(element).addClass('active');

    if(nivel === 1) {
        currentUniId = id;
        $('#btnNuevoNivel2').prop('disabled', false);
        cargarNivel2(id);
    }
}

function resetNivel2() {
    $('#btnNuevoNivel2').prop('disabled', true);
    $("#searchNivel2").prop("disabled", true).val('');
    $("#listNivel2").html('<div class="empty-state"><i class="fa fa-arrow-left fa-2x mb-2"></i><span>Seleccione un departamento a la izquierda</span></div>');
}

// ==========================================
// 3. OPERACIONES CRUD (NUEVO, EDITAR, GUARDAR)
// ==========================================

function nuevo(nivel) {
    $('#organigrama_form').trigger('reset');
    $('#id').val('');
    $('#nivel').val(nivel);
    
    let titulo = nivel === 1 ? "Nuevo Departamento / Oficina" : "Nueva Unidad Funcional / Equipo";
    
    $('#padre_id').val(nivel === 1 ? '' : currentUniId);

    $('#lbltitulo').html(`<i class="fa fa-plus-circle text-primary mr-2"></i> ${titulo}`);
    $('#modalmantenimiento').modal('show');
}

function editar(nivel, id) {
    $.post("../../controller/organigrama.php?op=mostrar", { org_id: id }, function(data) {
        data = JSON.parse(data);
        
        $('#id').val(data.org_id);
        $('#nivel').val(data.nivel);
        $('#nombre').val(data.org_nom);
        $('#padre_id').val(data.padre_id);

        $('#lbltitulo').html(`<i class="fa fa-edit text-warning mr-2"></i> Editar Registro`);
        $('#modalmantenimiento').modal('show');
    });
}

function guardarRegistro(e) {
    e.preventDefault();
    
    let nivel = parseInt($('#nivel').val());
    let formData = new FormData($("#organigrama_form")[0]);

    $.ajax({
        url: "../../controller/organigrama.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            $('#modalmantenimiento').modal('hide');
            Swal.fire('¡Éxito!', 'El registro se guardó correctamente', 'success');
            
            if(nivel === 1) {
                cargarNivel1();
            } else {
                cargarNivel2(currentUniId);
            }
        }
    });
}

function eliminar(nivel, id) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "Este registro se ocultará del organigrama.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: '#d33'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/organigrama.php?op=eliminar", { org_id: id }, function() {
                Swal.fire('¡Eliminado!', 'El registro fue dado de baja.', 'success');
                
                if(nivel === 1) {
                    cargarNivel1();
                } else {
                    cargarNivel2(currentUniId);
                }
            });
        }
    });
}

// ==========================================
// 4. CARGA MASIVA MEDIANTE EXCEL (JS PURO)
// ==========================================

function cargarExcel(e) {
    e.preventDefault();
    
    let fileInput = $("#file_excel")[0];
    if(fileInput.files.length === 0) {
        Swal.fire('Atención', 'Seleccione o arrastre un archivo Excel primero', 'warning');
        return;
    }

    Swal.fire({
        title: 'Procesando archivo...',
        text: 'Por favor, espere mientras se organiza el organigrama.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    let file = fileInput.files[0];
    let reader = new FileReader();

    reader.onload = function(e) {
        let data = new Uint8Array(e.target.result);
        
        try {
            let workbook = XLSX.read(data, {type: 'array'});
            let firstSheet = workbook.SheetNames[0];
            
            // 1. Forzamos la lectura con defval: "" para evitar que ignore columnas vacías a la derecha
            let rawData = XLSX.utils.sheet_to_json(workbook.Sheets[firstSheet], {header: 1, defval: ""}); 

            // 2. Limpiamos y blindamos la matriz asegurando que cada fila contenga estrictamente [ColA, ColB]
            let excelData = rawData.map(fila => {
                return [
                    fila[0] !== undefined && fila[0] !== null ? String(fila[0]).trim() : "",
                    fila[1] !== undefined && fila[1] !== null ? String(fila[1]).trim() : ""
                ];
            });

            // Se lo enviamos al controlador PHP mediante AJAX
            $.ajax({
                url: "../../controller/organigrama.php?op=importar_excel",
                type: "POST",
                data: { datos: JSON.stringify(excelData) }, 
                success: function(respuesta) {
                    $('#modalcarga').modal('hide');
                    $('#form_carga_excel').trigger('reset'); 
                    
                    if(respuesta.trim() === "ok") {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Importación Exitosa!',
                            text: 'El organigrama se ha actualizado correctamente.'
                        });
                        cargarNivel1(); 
                    } else {
                        Swal.fire('Hubo un problema', respuesta, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'No se pudo conectar con el servidor', 'error');
                }
            });
        } catch (error) {
            Swal.fire('Error', 'El archivo no tiene el formato correcto o está dañado.', 'error');
        }
    };

    reader.readAsArrayBuffer(file);
}