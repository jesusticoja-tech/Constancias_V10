let calAdminObj = null;
let eventosAdminCache = [];

$(document).ready(function() {
    cargarCalendarioAdmin();
    $('#cal_filter_estado').on('change', function() {
        renderCalendarioAdmin();
    });
});

function cargarCalendarioAdmin() {
    $.post("../../controller/usuportal.php?op=get_dashboard_usuario", function(data) {
        try {
            let res = typeof data === 'string' ? JSON.parse(data) : data;
            eventosAdminCache = Array.isArray(res.calendario) ? res.calendario : [];
            renderCalendarioAdmin();
        } catch (e) {
            console.error("Error cargando calendario:", e);
        }
    });
}

function renderCalendarioAdmin() {
    let estadoFiltro = $('#cal_filter_estado').val() || '';
    let filtrados = eventosAdminCache.filter(ev => {
        if (!estadoFiltro) return true;
        return (ev.extendedProps && ev.extendedProps.estado === estadoFiltro);
    });

    let el = document.getElementById('calendar_admin');
    if (!el || typeof FullCalendar === 'undefined') return;
    if (calAdminObj) calAdminObj.destroy();

    let esMovil = window.innerWidth < 768;
    calAdminObj = new FullCalendar.Calendar(el, {
        initialView: esMovil ? 'listMonth' : 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        contentHeight: 'auto',
        expandRows: true,
        headerToolbar: esMovil
            ? { left: 'prev,next today', center: 'title', right: 'listMonth,dayGridMonth' }
            : { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,listMonth' },
        events: filtrados,
        eventClick: function(info) {
            let p = info.event.extendedProps || {};
            $('#cal_titulo').text(info.event.title);
            $('#cal_estado').text(p.estado || '-');
            $('#cal_unidad').text(p.unidad || '-');
            $('#cal_modalidad').text(p.modalidad || '-');
            $('#cal_fechas').text((p.fecha_inicio || '-') + (p.fecha_fin && p.fecha_fin !== p.fecha_inicio ? ' al ' + p.fecha_fin : ''));
            $('#cal_horario').text(p.horario || 'Por definir');
            $('#cal_horas').text((p.horas || 0) + ' horas');
            $('#cal_lugar').text(p.lugar || 'Por definir');
            $('#modalCalAdmin').modal('show');
        }
    });
    calAdminObj.render();
}
