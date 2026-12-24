var usu_id = $('#usu_idx').val();

// ==========================================
// VARIABLES GLOBALES (Motor Nativo)
// ==========================================
let usuarioDataLocal = [];
let usuarioDataFiltered = [];
let currentPage = 1;
let currentLimit = 10;

// Variables para el ordenamiento (Sorting)
let currentSortColumn = -1; // -1 significa sin ordenamiento inicial
let isAscending = true;

function init(){
    $("#usuario_form").on("submit",function(e){
        guardaryeditar(e);
    });
}

$(document).ready(function(){
    // Inicializar Select2 en el Modal
    $('#rol_id').select2({
        dropdownParent: $('#modalmantenimiento')
    });
    $('#org_id').select2({
        dropdownParent: $('#modalmantenimiento')
    });

    cargarDepartamentosSelect();

    $('#rol_id').on('change', function() {
        let esJefe = String($(this).val()) === '3';
        $('#box_org_id').toggle(esJefe);
        $('#org_id').prop('required', esJefe);
        if (!esJefe) {
            $('#org_id').val('').trigger('change.select2');
        }
    });
    
    // Carga inicial de datos desde el backend
    cargarTablaUsuarios();

    // Activar los controles de ordenamiento en las cabeceras
    configurarCabecerasOrdenables();

    // Abrir automáticamente modal SMTP si se llega desde Emisión de Constancias (?open_smtp=1)
    try {
        const paramsUrl = new URLSearchParams(window.location.search);
        if (paramsUrl.get('open_smtp') === '1') {
            abrirModalSmtp();
        }
    } catch (e) {}

    $('#smtp_enabled').on('change', function() {
        actualizarBadgeSmtp($(this).is(':checked'));
    });

    // ==========================================
    // EVENTOS DE LA TABLA NATIVA
    // ==========================================
    $('#custom_search').on('keyup', function() { aplicarFiltrosUsuarios(); });
    
    $('#custom_limit').change(function() { 
        currentLimit = parseInt($(this).val()); 
        currentPage = 1; 
        renderizarTablaUsuarios(); 
    });
    
    $('#btnPagePrev').click(function() { 
        if (currentPage > 1) { 
            currentPage--; 
            renderizarTablaUsuarios(); 
        } 
    });
    
    $('#btnPageNext').click(function() { 
        let totalPages = Math.ceil(usuarioDataFiltered.length / currentLimit) || 1;
        if (currentPage < totalPages) { 
            currentPage++; 
            renderizarTablaUsuarios(); 
        } 
    });
    
    $('#btnExportarExcel').click(function() { exportarTablaAExcel(); });

    // Inicializar herramientas UI
    $('[data-toggle="tooltip"]').tooltip();
    $('[data-toggle="popover"]').popover();

    // Si viene redirigido desde otro módulo para configurar SMTP, abrir el modal automáticamente
    if (new URLSearchParams(window.location.search).get('open_smtp') === '1') {
        abrirModalSmtp();
    }
});

// Helper para limpiar código HTML de los strings a la hora de buscar y ordenar
function extraerTextoPlano(html) {
    let tmp = document.createElement("DIV");
    tmp.innerHTML = html || "";
    return (tmp.textContent || tmp.innerText || "").toLowerCase().trim();
}

// ==========================================
// CONFIGURACIÓN DE ORDENAMIENTO (SORTING)
// ==========================================
function configurarCabecerasOrdenables() {
    let theadRow = $('#usuario_data_custom thead tr');
    
    // Recorremos cada "th" (columna)
    theadRow.find('th').each(function(index) {
        let th = $(this);
        
        // Excluimos la última columna ("Acciones") que AHORA es el índice 6
        if (index < 6) {
            // Estilos para indicar que es clickeable
            th.css({
                'cursor': 'pointer',
                'user-select': 'none'
            }).attr('title', 'Clic para ordenar');
            
            // Agregamos el icono gris por defecto a todas las columnas
            th.append(' <i class="fa fa-sort text-muted ml-1" style="font-size: 0.85em; opacity: 0.5;"></i>');

            // Evento al hacer clic
            th.on('click', function() {
                if (currentSortColumn === index) {
                    isAscending = !isAscending; // Invierte el orden si es la misma columna
                } else {
                    currentSortColumn = index;
                    isAscending = true; // Por defecto de A a Z la primera vez
                }
                
                // 1. Limpiar todos los íconos actuales
                theadRow.find('i.fa-sort, i.fa-sort-asc, i.fa-sort-desc').remove();
                
                // 2. Reponer el ícono inactivo a las columnas que NO están seleccionadas
                theadRow.find('th').each(function(i) {
                    if (i < 6 && i !== index) {
                        $(this).append(' <i class="fa fa-sort text-muted ml-1" style="font-size: 0.85em; opacity: 0.5;"></i>');
                    }
                });

                // 3. Poner el ícono activo (arriba o abajo) en la columna seleccionada
                let icon = isAscending ? 
                    ' <i class="fa fa-sort-asc text-primary ml-1" style="font-size: 1em;"></i>' : 
                    ' <i class="fa fa-sort-desc text-primary ml-1" style="font-size: 1em;"></i>';
                th.append(icon);

                // Disparamos la función que ordena y renderiza
                aplicarFiltrosUsuarios();
            });
        }
    });
}

// ==========================================
// LÓGICA DE LISTADO, FILTRADO Y RENDERIZADO
// ==========================================
function cargarTablaUsuarios() {
    // Actualizamos colspan a 7
    $('#tbody_usuario_data').html('<tr><td colspan="7" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando usuarios...</td></tr>');
    
    $.ajax({
        url: "../../controller/usuario.php?op=listar",
        type: "post",
        dataType: "json",
        success: function(response) {
            usuarioDataLocal = response.aaData || [];
            aplicarFiltrosUsuarios();
        },
        error: function(xhr, error, thrown) {
            console.error("Error al obtener los datos:", error);
            $('#tbody_usuario_data').html('<tr><td colspan="7" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle mr-2"></i>Error al obtener los datos.</td></tr>');
        }
    });
}

function aplicarFiltrosUsuarios() {
    // 1. Filtro de Búsqueda Rápida
    let fSearch = $('#custom_search').val().trim().toLowerCase();
    
    usuarioDataFiltered = usuarioDataLocal.filter(row => {
        let rowText = row.map(cell => extraerTextoPlano(cell)).join(" ");
        return fSearch === "" || rowText.includes(fSearch);
    });
    
    // 2. Ordenamiento Automático (Números y Letras)
    if (currentSortColumn !== -1) {
        usuarioDataFiltered.sort((a, b) => {
            let valA = extraerTextoPlano(a[currentSortColumn]);
            let valB = extraerTextoPlano(b[currentSortColumn]);

            // Intentamos convertir a número (útil para la columna ID)
            let numA = parseFloat(valA);
            let numB = parseFloat(valB);

            if (!isNaN(numA) && !isNaN(numB)) {
                return isAscending ? numA - numB : numB - numA;
            }
            
            // Si es texto, usamos ordenamiento alfabético
            if (valA < valB) return isAscending ? -1 : 1;
            if (valA > valB) return isAscending ? 1 : -1;
            return 0;
        });
    }
    
    currentPage = 1;
    renderizarTablaUsuarios();
}

function renderizarTablaUsuarios() {
    let tbody = $('#tbody_usuario_data');
    tbody.empty();

    if (usuarioDataFiltered.length === 0) {
        tbody.append('<tr><td colspan="7" class="text-center text-muted py-4"><i class="fa fa-users fa-2x mb-2 d-block"></i> No se encontraron usuarios.</td></tr>');
        actualizarPaginacionUsuarios();
        return;
    }

    let start = (currentPage - 1) * currentLimit;
    let end = start + currentLimit;
    
    usuarioDataFiltered.slice(start, end).forEach(row => {
        let tr = $('<tr>');
        // Orden de columnas de tu PHP ACTUALIZADO: 
        // 0:ID, 1:Nombres, 2:Rol, 3:Departamento, 4:Correo, 5:Pass, 6:Acciones
        row.forEach((cell, i) => {
            // Centramos la columna ID (0) y Acciones (6)
            if(i === 0 || i === 6) {
                tr.append(`<td class="text-center align-middle">${cell}</td>`);
            } else {
                tr.append(`<td class="align-middle">${cell}</td>`);
            }
        });
        tbody.append(tr);
    });

    actualizarPaginacionUsuarios();
}

function actualizarPaginacionUsuarios() {
    let total = usuarioDataFiltered.length;
    let pages = Math.ceil(total / currentLimit) || 1;
    
    $('#custom_page_indicator').text(`Página ${currentPage} de ${pages}`);
    
    let start = total === 0 ? 0 : ((currentPage - 1) * currentLimit) + 1;
    let end = Math.min(currentPage * currentLimit, total);
    $('#custom_pagination_info').text(`Mostrando ${start} al ${end} de ${total} registros`);
    
    $('#btnPagePrev').prop('disabled', currentPage === 1);
    $('#btnPageNext').prop('disabled', currentPage === pages || total === 0);
}

function exportarTablaAExcel() {
    if (usuarioDataFiltered.length === 0) {
        Swal.fire('Atención', 'No hay datos para exportar.', 'warning');
        return;
    }
    
    let csvContent = "data:text/csv;charset=utf-8,\uFEFF";
    // AÑADIMOS EL DEPARTAMENTO AL EXCEL
    let headers = ["ID", "Apellidos y Nombres", "Rol", "Departamento", "Correo Electrónico", "Contraseña"];
    csvContent += headers.join(";") + "\r\n";

    usuarioDataFiltered.forEach(row => {
        // Obtenemos de la columna 0 a la 5 (excluyendo la 6 de Acciones)
        let rowData = [row[0], row[1], row[2], row[3], row[4], row[5]]; 
        csvContent += rowData.map(cell => `"${extraerTextoPlano(cell).replace(/"/g, '""')}"`).join(";") + "\r\n";
    });

    let link = document.createElement("a");
    link.href = encodeURI(csvContent);
    link.download = "Usuarios_Sistema_HSJL.csv";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// ==========================================
// OPERACIONES CRUD INSTITUCIONALES
// ==========================================
function guardaryeditar(e){
    e.preventDefault();
    var formData = new FormData($("#usuario_form")[0]);
    $.ajax({
        url: "../../controller/usuario.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data){
            let res = data;
            if (typeof data === 'string') {
                try { res = JSON.parse(data); } catch (err) { res = { ok: true }; }
            }
            if (res && res.ok === false) {
                Swal.fire('Error', res.error || 'No se pudo guardar el usuario.', 'error');
                return;
            }
            cargarTablaUsuarios(); 
            $('#modalmantenimiento').modal('hide');
            Swal.fire({
                title: 'Correcto!',
                text: 'Usuario registrado o actualizado correctamente.',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            });
        },
        error: function(xhr){
            let msg = 'Error al guardar el usuario en el servidor.';
            try {
                let res = JSON.parse(xhr.responseText);
                if (res && res.error) msg = res.error;
            } catch (err) {}
            Swal.fire('Error', msg, 'error');
        }
    });
}

function cargarDepartamentosSelect() {
    $.post("../../controller/organigrama.php?op=listar_padres", function(data) {
        try {
            let rows = typeof data === 'string' ? JSON.parse(data) : data;
            let html = '<option value="">Seleccione un departamento / unidad</option>';
            if (Array.isArray(rows)) {
                rows.forEach(r => {
                    html += `<option value="${r.org_id}">${r.org_nom}</option>`;
                });
            }
            $('#org_id').html(html);
        } catch (e) {}
    });
}

function editar(usu_id){
    $.post("../../controller/usuario.php?op=mostrar", {usu_id: usu_id}, function(data) {
        data = JSON.parse(data);
        $('#usu_id').val(data.usu_id);
        $('#usu_nom').val(data.usu_nom);
        $('#rol_id').val(data.rol_id).trigger('change');
        $('#usu_correo').val(data.usu_correo);
        $('#usu_pass').val('').prop('required', false).attr('placeholder', 'Dejar vacío para mantener la contraseña actual');
        if (data.org_id) {
            $('#org_id').val(data.org_id).trigger('change');
        }
    });
    $('#lbltitulo').html('<i class="fa fa-edit mr-2"></i> Editar Perfil de Usuario');
    $('#modalmantenimiento').modal('show');
}

function eliminar(usu_id){
    Swal.fire({
        title: "Eliminar Usuario",
        text: "¿Está seguro de que desea retirar el acceso a este usuario?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/usuario.php?op=eliminar", {usu_id: usu_id}, function(data) {
                cargarTablaUsuarios();
                Swal.fire({
                    title: 'Eliminado!',
                    text: 'El usuario ha sido eliminado correctamente del sistema.',
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                });
            });
        }
    });
}

function nuevo(){
    $('#usu_id').val('');
    $('#usuario_form')[0].reset();
    $('#usu_pass').prop('required', true).attr('placeholder', 'Asigne una contraseña segura');
    $('#rol_id').val('').trigger('change');
    $('#org_id').val('').trigger('change');
    $('#lbltitulo').html('<i class="fa fa-user-plus mr-2"></i> Registrar Nuevo Usuario');
    $('#modalmantenimiento').modal('show');
}

function actualizarBadgeSmtp(activo) {
    if (activo) {
        $('#smtp_status_badge').removeClass('badge-secondary').addClass('badge-success').text('ACTIVO');
    } else {
        $('#smtp_status_badge').removeClass('badge-success').addClass('badge-secondary').text('INACTIVO');
    }
}

function aplicarPresetSmtp(tipo) {
    if (tipo === 'gmail') {
        $('#smtp_host').val('smtp.gmail.com');
        $('#smtp_port').val(587);
        $('#smtp_secure').val('tls');
    } else if (tipo === 'gmail_ssl') {
        $('#smtp_host').val('smtp.gmail.com');
        $('#smtp_port').val(465);
        $('#smtp_secure').val('ssl');
    } else if (tipo === 'outlook') {
        $('#smtp_host').val('smtp.office365.com');
        $('#smtp_port').val(587);
        $('#smtp_secure').val('tls');
    }
    $('#smtp_enabled').prop('checked', true);
    actualizarBadgeSmtp(true);
}

function abrirModalSmtp() {
    $.post("../../controller/consulta.php?op=obtener_smtp", function(data) {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        let activo = !!res.enabled;
        $('#smtp_enabled').prop('checked', activo);
        actualizarBadgeSmtp(activo);
        $('#smtp_host').val(res.host || 'smtp.gmail.com');
        $('#smtp_port').val(res.port || 587);
        $('#smtp_secure').val(res.secure || 'tls');
        $('#smtp_user').val(res.user || '');
        $('#smtp_pass').val('');
        $('#smtp_from_name').val(res.from_name || 'Unidad de Recursos Humanos - Equipo de Gestión de la Capacitación y Rendimiento | Hospital SJL');
        $('#smtp_test_email').val('');
        if (res.has_pass) {
            $('#smtp_pass').attr('placeholder', '•••••••••••• (dejar vacío para conservar la guardada)');
            $('#smtp_pass_hint').html('<i class="fa fa-check-circle text-success mr-1"></i> Ya existe una contraseña guardada.');
        } else {
            $('#smtp_pass').attr('placeholder', 'Clave de aplicación de 16 caracteres');
            $('#smtp_pass_hint').html('<i class="fa fa-exclamation-circle text-warning mr-1"></i> Aún no se ha registrado una contraseña SMTP.');
        }
        $('#modalSmtp').modal('show');
    });
}

function probarConfigSmtp() {
    Swal.fire({
        title: 'Probando conexión SMTP...',
        text: 'Conectando con el servidor y enviando correo institucional de prueba.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    $.post("../../controller/consulta.php?op=probar_smtp", {
        host: $('#smtp_host').val().trim(),
        port: $('#smtp_port').val(),
        secure: $('#smtp_secure').val(),
        user: $('#smtp_user').val().trim(),
        pass: $('#smtp_pass').val().trim(),
        from_name: $('#smtp_from_name').val().trim(),
        destino: $('#smtp_test_email').val().trim()
    }, function(data) {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        if (res.ok) {
            Swal.fire('¡Correo de prueba enviado!', res.mensaje, 'success');
        } else {
            Swal.fire('Error en la prueba SMTP', res.mensaje || 'No se pudo conectar al servidor SMTP.', 'error');
        }
    }).fail(function(xhr) {
        Swal.fire('Error de servidor', xhr.responseText || 'No se pudo completar la prueba SMTP.', 'error');
    });
}

function guardarConfigSmtp() {
    $.post("../../controller/consulta.php?op=guardar_smtp", {
        enabled: $('#smtp_enabled').is(':checked') ? '1' : '0',
        host: $('#smtp_host').val().trim(),
        port: $('#smtp_port').val(),
        secure: $('#smtp_secure').val(),
        user: $('#smtp_user').val().trim(),
        pass: $('#smtp_pass').val().trim(),
        from_email: $('#smtp_user').val().trim(),
        from_name: $('#smtp_from_name').val().trim()
    }, function(data) {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        if (res.ok) {
            $('#modalSmtp').modal('hide');
            Swal.fire('Guardado', res.mensaje || 'Configuración SMTP guardada correctamente.', 'success');
        } else {
            Swal.fire('Atención', res.mensaje || 'No se pudo guardar la configuración SMTP.', 'warning');
        }
    }).fail(function(xhr) {
        Swal.fire('Error', 'Error al guardar la configuración SMTP: ' + (xhr.responseText || xhr.statusText), 'error');
    });
}

init();