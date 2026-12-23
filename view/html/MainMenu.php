<?php
    // =================================================================
    // LÓGICA DE CIERRE DE SESIÓN POR INACTIVIDAD (AUTOCONTENIDA)
    // =================================================================
    if (isset($_GET['inactividad']) && $_GET['inactividad'] == 'true') {
        require_once("../../config/conexion.php");
        session_destroy();
        // Se usa JS para redirigir porque el HTML ya empezó a cargar y header() daría error
        echo "<script>window.location.href='".Conectar::ruta()."index.php';</script>";
        exit();
    }
?>

<style>
    /* Ajustes finos para oxigenar el menú lateral (textos y espaciados) */
    .br-sideleft-menu .menu-item-label {
        font-size: 0.85rem;
        letter-spacing: 0.2px;
        padding-right: 15px; 
        white-space: normal; 
        line-height: 1.3;
    }
    .br-sideleft-menu .br-menu-item {
        padding: 12px 15px; 
    }
    .br-menu-sub .nav-link {
        font-size: 0.8rem;
        padding-top: 6px;
        padding-bottom: 6px;
    }
    
    /* Corrección del logo para que no se desborde */
    .br-logo-custom {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        background-color: transparent !important;
        height: 60px !important; 
        border-bottom: 1px solid rgba(255, 255, 255, 0.05); 
        overflow: hidden; 
    }
    .br-logo-custom img {
        max-width: 100%; 
        max-height: 45px; 
        object-fit: contain;
    }
</style>

<div class="br-logo">
    <a href="#">
        <img src="../../public/img/hsjl.png" width="150" alt="Logo HSJL"/>
    </a>
    <button type="button" id="btnCloseSidebarMobile" class="btn-close-sidebar-mobile" aria-label="Cerrar menú">
        <i class="fa fa-times"></i>
    </button>
</div>

<div class="br-sideleft overflow-y-auto">
    <div class="br-sideleft-menu">

        <?php
            // =================================================================
            // VISTA EXCLUSIVA PARA ADMINISTRADORES (ROL 2)
            // =================================================================
            if($_SESSION["rol_id"] == 2){
        ?>
            <!-- Bloque 1: Reportes -->
            <label class="sidebar-label pd-x-15 mg-t-20">Métricas y Analítica</label>
            
            <a href="#" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-stats-bars tx-24"></i>
                    <span class="menu-item-label">Reportes Estratégicos</span>
                    <i class="menu-item-arrow fa fa-angle-down"></i>
                </div>
            </a>
            <ul class="br-menu-sub nav flex-column">
                <li class="nav-item">
                    <a href="../Dashboard/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Panel de Control</span></div>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="../AdminMntReportes/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Reportes y Notificaciones</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminCalendario/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Calendario de Capacitaciones</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminTrazabilidad/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Trazabilidad de Certificados</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminEncuestas/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Encuestas de Satisfacción</span></div>
                    </a>
                </li>
            </ul>

            <!-- Bloque 2: Gestión de RRHH -->
            <label class="sidebar-label pd-x-15 mg-t-20">Gestión del Talento Humano</label>
            
            <a href="#" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-person-stalker tx-24"></i>
                    <span class="menu-item-label">Padrón Institucional</span>
                    <i class="menu-item-arrow fa fa-angle-down"></i>
                </div>
            </a>
            <ul class="br-menu-sub nav flex-column">
                <li class="nav-item">
                    <a href="../AdminMntPersonal/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Directorio de Servidores</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminBrechas/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Análisis de Brechas</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminLegajo/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Legajo Académico</span></div>
                    </a>
                </li>
            </ul>

            <!-- Bloque 3: Formación -->
            <a href="#" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-calendar tx-24"></i>
                    <span class="menu-item-label">Formación y Desarrollo</span>
                    <i class="menu-item-arrow fa fa-angle-down"></i>
                </div>
            </a>
            <ul class="br-menu-sub nav flex-column">
                <li class="nav-item">
                    <a href="../AdminMntPDP/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Matriz PDP</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminMntTema/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Formatos y Planes de Capacitación</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminMntPlantilla/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Diseñador de Plantillas</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminDetalleConstancia/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Emisión de Constancias y Certificados</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminAsistenciaQR/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Asistencia en Vivo (QR)</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminCursosVirtuales/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Cursos Grabados y Pre-Test</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../Consulta/" target="_blank" rel="noopener noreferrer" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Portal de Consulta Pública <i class="fa fa-external-link ml-1"></i></span></div>
                    </a>
                </li>
            </ul>

            <!-- Bloque 4: Administración -->
            <label class="sidebar-label pd-x-15 mg-t-20">Administración del Sistema</label>
            
            <a href="#" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-sitemap tx-24"></i>
                    <span class="menu-item-label">Estructura Orgánica</span>
                    <i class="menu-item-arrow fa fa-angle-down"></i>
                </div>
            </a>
            <ul class="br-menu-sub nav flex-column">
                <li class="nav-item">
                    <a href="../AdminOrganigrama/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Mantenimiento de Unidades</span></div>
                    </a>
                </li>
            </ul>

            <a href="#" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-gear-outline tx-24"></i>
                    <span class="menu-item-label">Seguridad y Accesos</span>
                    <i class="menu-item-arrow fa fa-angle-down"></i>
                </div>
            </a>
            <ul class="br-menu-sub nav flex-column">
                <li class="nav-item">
                    <a href="../AdminMntUsuario/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Cuentas de Usuario</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../AdminConfiguracion/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Configuración Institucional</span></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../UsuPerfil/" class="br-menu-link">
                        <div class="nav-link"><span class="menu-item-label">Ajustes de Perfil</span></div>
                    </a>
                </li>
            </ul>

        <?php
            // =================================================================
            // VISTA PARA JEFES DE DEPARTAMENTO (ROL 3)
            // =================================================================
            } else if ($_SESSION["rol_id"] == 3) {
        ?>
            <label class="sidebar-label pd-x-15 mg-t-20">Portal de Jefatura</label>
            
            <a href="../UsuJefe/" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-pencil-square-o tx-24"></i>
                    <span class="menu-item-label">Firmas y Autorizaciones</span>
                </div>
            </a>

            <a href="../AdminCalendario/" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-calendar tx-20"></i>
                    <span class="menu-item-label">Calendario Programado</span>
                </div>
            </a>

            <a href="../UsuPortal/" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-bookmarks-outline tx-24"></i>
                    <span class="menu-item-label">Mis Capacitaciones</span>
                </div>
            </a>

            <a href="../UsuCursosVirtuales/" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-play-circle tx-22"></i>
                    <span class="menu-item-label">Cursos Grabados (Aula Virtual)</span>
                </div>
            </a>

            <label class="sidebar-label pd-x-15 mg-t-20">Configuración</label>
            <a href="../UsuPerfil/" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-person-outline tx-24"></i>
                    <span class="menu-item-label">Ajustes de Perfil</span>
                </div>
            </a>

        <?php
            // =================================================================
            // VISTA PARA USUARIOS ESTÁNDAR (ROL 1)
            // =================================================================
            } else {
        ?>
            <label class="sidebar-label pd-x-15 mg-t-20">Portal del Servidor</label>
            
            <a href="../UsuPortal/" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-stats-bars tx-24"></i>
                    <span class="menu-item-label">Mi Panel y Capacitaciones</span>
                </div>
            </a>

            <a href="../UsuCursosVirtuales/" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-play-circle tx-22"></i>
                    <span class="menu-item-label">Cursos Grabados (Aula Virtual)</span>
                </div>
            </a>

            <a href="../UsuPortal/#seccion-programadas" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-bullhorn tx-20"></i>
                    <span class="menu-item-label">Cursos Programados</span>
                </div>
            </a>

            <a href="../UsuPortal/#seccion-calendario" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-calendar tx-20"></i>
                    <span class="menu-item-label">Calendario Académico</span>
                </div>
            </a>

            <label class="sidebar-label pd-x-15 mg-t-20">Configuración</label>
            <a href="../UsuPerfil/" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-person-outline tx-24"></i>
                    <span class="menu-item-label">Ajustes de Perfil</span>
                </div>
            </a>
        <?php
            }
        ?>

    </div>
</div>
<div id="mobileMenuBackdrop" class="mobile-menu-backdrop" aria-hidden="true"></div>

<!-- ======================================================================= -->
<!-- SCRIPT DE SEGURIDAD: CIERRE DE SESIÓN POR INACTIVIDAD                   -->
<!-- ======================================================================= -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Definir el tiempo máximo de inactividad (Ejemplo: 15 minutos)
    // 15 * 60 * 1000 = 900,000 milisegundos
    const MAX_TIEMPO_INACTIVIDAD = 15 * 60 * 1000; 
    let temporizadorInactividad;

    // Función que se ejecuta cuando el tiempo se agota
    function cerrarSesionPorInactividad() {
        Swal.fire({
            title: 'Sesión Expirada',
            text: 'Por tu seguridad, hemos cerrado la sesión debido a inactividad.',
            icon: 'warning',
            showCancelButton: false,
            confirmButtonColor: '#005c97',
            confirmButtonText: 'Volver a iniciar sesión',
            allowOutsideClick: false,
            allowEscapeKey: false,
            customClass: { popup: 'modal-custom-radius' }
        }).then((result) => {
            if (result.isConfirmed) {
                // Al confirmar, redirigimos a la misma página actual activando el código PHP superior
                window.location.href = "?inactividad=true"; 
            }
        });
    }

    // Función para reiniciar el reloj de arena
    function resetearTemporizador() {
        clearTimeout(temporizadorInactividad);
        temporizadorInactividad = setTimeout(cerrarSesionPorInactividad, MAX_TIEMPO_INACTIVIDAD);
    }

    // Detectar cualquier actividad del usuario para reiniciar el reloj (passive en táctil/scroll para fluidez 60fps)
    window.addEventListener('load', resetearTemporizador);
    document.addEventListener('mousemove', resetearTemporizador, { passive: true });
    document.addEventListener('keypress', resetearTemporizador, { passive: true });
    document.addEventListener('mousedown', resetearTemporizador, { passive: true });
    document.addEventListener('touchstart', resetearTemporizador, { passive: true });
    document.addEventListener('click', resetearTemporizador, { passive: true });
    document.addEventListener('scroll', resetearTemporizador, { passive: true });
});
</script>