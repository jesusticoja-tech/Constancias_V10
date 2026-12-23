<script src="../../public/lib/jquery/jquery.js"></script>
<script src="../../public/lib/popper.js/popper.js"></script>
<script src="../../public/lib/bootstrap/bootstrap.js"></script>
<script src="../../public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
<script src="../../public/lib/moment/moment.js"></script>
<script src="../../public/lib/jquery-ui/jquery-ui.js"></script>
<script src="../../public/lib/jquery-switchbutton/jquery.switchButton.js"></script>
<script src="../../public/lib/peity/jquery.peity.js"></script>
<script src="../../public/js/bracket.js?v=<?php echo filemtime(__DIR__ . '/../../public/js/bracket.js'); ?>"></script>

<script src="../../public/lib/datatables/jquery.dataTables.js"></script>
<script src="../../public/lib/datatables-responsive/dataTables.responsive.js"></script>

<script src="../../public/datatables/dataTables.buttons.min.js"></script>
<script src="../../public/datatables/buttons.html5.min.js"></script>
<script src="../../public/datatables/buttons.colVis.min.js"></script>
<script src="../../public/datatables/jszip.min.js"></script>

<script src="../../public/lib/select2/js/select2.min.js"></script>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
if (typeof $ !== 'undefined') {
    $.ajaxSetup({
        beforeSend: function(xhr, settings) {
            if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(settings.type || 'GET')) {
                var csrf = document.querySelector('meta[name="csrf-token"]');
                if (csrf) xhr.setRequestHeader('X-CSRF-TOKEN', csrf.getAttribute('content'));
            }
        }
    });
}
</script>

<script>
// Variable en memoria para rastrear si llegaron nuevas alertas
let cantidadAnteriorNoLeidas = -1;

$(document).ready(function() {
    // 1. Cargar notificaciones al iniciar la página
    cargarNotificacionesHeader();

    // 2. Refrescar automáticamente cada 30 segundos para mayor reactividad
    setInterval(cargarNotificacionesHeader, 30000);

    // 3. Simular "Marcar leídas" (Oculta la bolita roja)
    $('#btn_marcar_leidas').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation(); // Evita que se cierre el dropdown al dar clic
        $('#notif_counter').fadeOut();
        $('.notif-item').css('background-color', 'transparent'); // Quita el color de no leído
        
        // Reiniciamos el contador para que vuelva a sonar cuando lleguen nuevas
        cantidadAnteriorNoLeidas = 0; 
    });
});

function cargarNotificacionesHeader() {
    // Usamos $.ajax con dataType json para evitar errores de parseo por espacios ocultos
    $.ajax({
        url: "../../controller/reporte.php?op=listar_notificaciones",
        type: "POST",
        dataType: "json",
        success: function(res) {
            try {
                if (!Array.isArray(res)) res = [];

                let listContainer = $('#notif_list');
                listContainer.empty();

                // Tomamos solo los 5 primeros registros
                let topNotifs = res.slice(0, 5);
                let unreadCount = 0;

                if (topNotifs.length === 0) {
                    listContainer.html('<div class="p-3 text-center text-muted" style="font-size:0.85rem;">No tienes notificaciones recientes.</div>');
                    $('#notif_counter').hide();
                    return;
                }

                // Pintar cada ítem y contar las no leídas
                topNotifs.forEach(item => {
                    if (item.estado_lectura === '0' || item.estado_lectura === 0) unreadCount++;

                    // Configurar iconos y colores de fondo
                    let iconClass = '';
                    let bgClass = '';
                    let isUnreadStyle = (item.estado_lectura === '0' || item.estado_lectura === 0) ? 'background-color: #f1f5f9;' : '';

                    if (item.tipo === 'success') {
                        iconClass = 'fa-check'; 
                        bgClass = 'bg-success';
                    } else if (item.tipo === 'warning') {
                        iconClass = 'fa-exclamation-triangle'; 
                        bgClass = 'bg-warning'; 
                        if(item.estado_lectura === '0' || item.estado_lectura === 0) isUnreadStyle = 'background-color: #fffbeb;';
                    } else if (item.tipo === 'danger') {
                        iconClass = 'fa-times'; 
                        bgClass = 'bg-danger';
                    } else {
                        iconClass = 'fa-info'; 
                        bgClass = 'bg-primary';
                    }

                    let timeAgo = calcTimeHeader(item.fecha || item.fech_crea);

                    let html = `
                        <a href="../AdminMntReportes/" class="notif-item" style="${isUnreadStyle}">
                            <div class="notif-icon ${bgClass} shadow-sm">
                                <i class="fa ${iconClass}"></i>
                            </div>
                            <div class="notif-text">
                                ${item.mensaje}
                                <span class="notif-time"><i class="fa fa-clock-o mr-1"></i> ${timeAgo}</span>
                            </div>
                        </a>
                    `;
                    listContainer.append(html);
                });

                // Actualizar la bolita roja
                if (unreadCount > 0) {
                    $('#notif_counter').text(unreadCount > 9 ? '9+' : unreadCount).fadeIn();
                } else {
                    $('#notif_counter').hide();
                }

                // ========================================================
                // LÓGICA DE REPRODUCCIÓN DEL SONIDO
                // ========================================================
                // Evitamos que suene al cargar la página por primera vez (cuando es -1)
                if (cantidadAnteriorNoLeidas !== -1 && unreadCount > cantidadAnteriorNoLeidas) {
                    let sonido = document.getElementById("sonido_notificacion");
                    if (sonido) {
                        let playPromise = sonido.play();
                        if (playPromise !== undefined) {
                            playPromise.catch(error => {
                                console.log("El navegador bloqueó el sonido automático. El usuario debe interactuar con la pantalla primero.");
                            });
                        }
                    }
                }
                
                // Actualizamos la memoria
                cantidadAnteriorNoLeidas = unreadCount;

            } catch (e) {
                console.error("Error al procesar notificaciones en Header", e);
                $('#notif_list').html('<div class="p-3 text-center text-danger" style="font-size:0.85rem;">Error al procesar datos.</div>');
            }
        },
        error: function(xhr) {
            console.error("Error AJAX en Header:", xhr.responseText);
            $('#notif_list').html('<div class="p-3 text-center text-danger" style="font-size:0.85rem;">Error de conexión.</div>');
        }
    });
}

function calcTimeHeader(fechaStr) {
    if (!fechaStr) return '';
    let fechaDate = new Date(fechaStr.replace(' ', 'T'));
    let hoy = new Date();
    let diffMs = hoy - fechaDate;
    if(diffMs < 0) return 'Justo ahora';
    
    let diffMins = Math.floor(diffMs / 60000);
    if (diffMins < 60) return `Hace ${diffMins} min`;
    
    let diffHoras = Math.floor(diffMins / 60);
    if (diffHoras < 24) return `Hace ${diffHoras} horas`;
    
    let diffDias = Math.floor(diffHoras / 24);
    if (diffDias === 1) return `Ayer`;
    
    return `Hace ${diffDias} días`;
}
</script>