<style>
    /* Sobrescribir estilos base del Header Bracket */
    .br-header {
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        border-bottom: none;
        display: flex;
        align-items: center;
    }

    /* Ajuste para evitar el desborde horizontal */
    .br-header-right {
        flex: 1; /* Toma todo el espacio disponible respetando el menú izquierdo */
        min-width: 0; /* Crucial para que el truncate (text-overflow) funcione */
    }

    /* Título Institucional */
    .header-title-premium {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -0.3px;
        margin: 0;
        display: flex;
        align-items: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis; /* Pone "..." si no cabe */
    }

    /* Badge del Rol */
    .role-badge-premium {
        background: rgba(0, 92, 151, 0.08);
        color: #005c97;
        border: 1px solid rgba(0, 92, 151, 0.15);
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: none;
        white-space: nowrap;
    }

    /* ========================================================
       NUEVOS ESTILOS: NOTIFICACIONES (CAMPANA)
       ======================================================== */
    .notification-trigger {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: #f8fafc;
        color: #64748b;
        transition: all 0.2s ease;
        text-decoration: none !important;
        margin-right: 15px;
        border: 1px solid #e2e8f0;
    }

    .notification-trigger:hover {
        background-color: #f1f5f9;
        color: #005c97;
    }

    .notification-trigger i {
        font-size: 1.4rem;
    }

    .unread-indicator {
        position: absolute;
        top: -2px;
        right: -4px;
        background-color: #ef4444;
        color: white;
        font-size: 0.65rem;
        font-weight: bold;
        padding: 2px 5px;
        border-radius: 10px;
        border: 2px solid white;
        line-height: 1;
        min-width: 18px;
        text-align: center;
    }

    /* Panel de Notificaciones (Dropdown) */
    .dropdown-menu-notifications {
        width: min(320px, calc(100vw - 24px));
        max-width: calc(100vw - 24px);
        padding: 0 !important;
        overflow: hidden;
    }

    .notif-header {
        background-color: #f8fafc;
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 12px 12px 0 0;
    }

    .notif-list {
        max-height: 300px;
        overflow-y: auto;
        scrollbar-width: thin;
    }

    .notif-list::-webkit-scrollbar { width: 5px; }
    .notif-list::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }

    .notif-item {
        display: flex;
        padding: 12px 15px;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.2s;
        text-decoration: none !important;
        gap: 12px;
    }

    .notif-item:hover {
        background-color: #f8fafc;
    }

    .notif-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
        font-size: 0.9rem;
    }

    .notif-text {
        font-size: 0.8rem;
        color: #334155;
        line-height: 1.3;
    }

    .notif-text strong {
        color: #0f172a;
    }

    .notif-time {
        display: block;
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 4px;
        font-weight: 600;
    }

    /* ========================================================
       FIN NUEVOS ESTILOS NOTIFICACIONES
       ======================================================== */

    /* Contenedor del Perfil */
    .profile-trigger {
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        padding: 5px;
        border-radius: 50px;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    
    @media (min-width: 768px) {
        .profile-trigger {
            padding: 5px 8px 5px 15px; /* Más padding en escritorio */
        }
    }

    .profile-trigger:hover {
        background-color: #f8fafc;
    }

    .profile-name {
        font-weight: 600;
        color: #475569;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    /* Avatar Circular */
    .profile-avatar-small {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, #005c97 0%, #363795 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        position: relative;
        box-shadow: 0 4px 8px rgba(0, 92, 151, 0.2);
        flex-shrink: 0; /* Evita que el avatar se deforme */
    }

    /* Punto Verde de Conectado */
    .status-dot {
        position: absolute;
        bottom: 0;
        right: -2px;
        width: 12px;
        height: 12px;
        background-color: #10b981;
        border: 2px solid #ffffff;
        border-radius: 50%;
    }

    /* Dropdown Menú Premium */
    .dropdown-menu-premium {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        padding: 10px;
        margin-top: 10px;
        min-width: 220px;
        /* Forzar alineación a la derecha para que no se salga de la pantalla */
        right: 0 !important;
        left: auto !important;
    }

    .dropdown-menu-premium::before {
        content: '';
        position: absolute;
        top: -6px;
        right: 20px;
        width: 12px;
        height: 12px;
        background: #ffffff;
        transform: rotate(45deg);
        border-left: 1px solid #e2e8f0;
        border-top: 1px solid #e2e8f0;
    }

    .dropdown-menu-premium li a {
        border-radius: 8px;
        padding: 10px 15px;
        color: #475569;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .dropdown-menu-premium li a i {
        font-size: 1.2rem;
        color: #94a3b8;
        width: 24px;
        transition: all 0.2s;
    }

    .dropdown-menu-premium li a:hover {
        background-color: #f1f5f9;
        color: #005c97;
    }

    .dropdown-menu-premium li a:hover i {
        color: #005c97;
    }
    
    .dropdown-menu-premium hr {
        margin: 8px 0;
        border-top: 1px solid #f1f5f9;
    }

    /* === AJUSTES EXCLUSIVOS PARA MÓVILES === */
    @media (max-width: 575px) {
        .header-title-premium {
            font-size: 1rem;
        }
        .header-title-premium i {
            font-size: 1rem !important;
            margin-right: 0.5rem !important;
        }
        .ht-60.pd-x-20 {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }
        
        /* FIX ABSOLUTO: Notificaciones en cualquier tamaño de celular */
        .dropdown-menu-notifications {
            width: min(310px, calc(100vw - 20px)) !important; 
            max-width: calc(100vw - 20px) !important; /* Nunca excederá el ancho de la pantalla */
            right: -44px !important; /* Alinea respecto al borde derecho del viewport */
            left: auto !important;
        }
        .dropdown-menu-notifications::before {
            right: 54px !important; /* Alinea el triangulito justo encima de la campana */
        }
        .notification-trigger {
            margin-right: 10px;
        }
        
        /* Romper el texto obligatorio (Evita que se estire la caja) */
        .dropdown-menu-notifications .notif-item {
            white-space: normal !important;
            word-wrap: break-word !important;
            height: auto !important;
            display: flex !important;
        }
        .dropdown-menu-notifications .notif-text {
            white-space: normal !important;
            overflow: visible !important;
            display: block !important;
            width: 100% !important;
        }
    }
</style>

<div class="br-header">
    <div class="br-header-left">
        <div class="navicon-left hidden-md-down">
            <a id="btnLeftMenu" href="#" aria-label="Alternar menú lateral"><i class="icon ion-navicon-round" style="color: #475569;"></i></a>
        </div>
        <div class="navicon-left hidden-lg-up">
            <a id="btnLeftMenuMobile" href="#" aria-label="Abrir menú de navegación"><i class="icon ion-navicon-round" style="color: #475569;"></i></a>
        </div>
    </div>

    <div class="br-header-right">
        <div class="ht-60 bg-white pd-x-20 d-flex align-items-center justify-content-between w-100">
            
            <h4 class="header-title-premium mg-r-10" title="Equipo de Capacitación">
                <i class="fa fa-graduation-cap text-primary mr-2" style="font-size: 1.2rem;"></i>
                <span class="d-inline-block text-truncate">Equipo de Capacitación</span>
            </h4>

            <div class="d-flex align-items-center flex-shrink-0">
                
                <span class="role-badge-premium mg-r-15 hidden-xs-down">
                    <?php 
                        $roles = [
                            1 => "Usuario",
                            2 => "Administrador",
                            3 => "Jefe de Departamento"
                        ];
                        echo $roles[$_SESSION["rol_id"]] ?? "Desconocido";
                    ?>
                </span>

                <!-- ===================================== -->
                <!-- SECCIÓN DE NOTIFICACIONES DINÁMICAS   -->
                <!-- ===================================== -->
                <div class="dropdown">
                    <a href="#" class="notification-trigger" data-toggle="dropdown">
                        <i class="icon ion-ios-bell-outline"></i>
                        <span class="unread-indicator" id="notif_counter" style="display: none;">0</span>
                    </a>
                    
                    <div class="dropdown-menu dropdown-menu-premium dropdown-menu-notifications">
                        <div class="notif-header d-flex justify-content-between align-items-center">
                            <span class="tx-uppercase tx-bold tx-12 text-primary" style="letter-spacing: 0.5px;">Notificaciones</span>
                            <a href="#" id="btn_marcar_leidas" class="tx-11 text-muted hover-info" style="text-decoration: underline;">Marcar leídas</a>
                        </div>
                        
                        <!-- CONTENEDOR CON ID PARA JAVASCRIPT -->
                        <div class="notif-list" id="notif_list">
                            <!-- Estado de carga inicial -->
                            <div class="p-3 text-center text-muted" style="font-size: 0.85rem;">
                                <i class="fa fa-spinner fa-spin mr-2"></i> Cargando notificaciones...
                            </div>
                        </div>
                        
                        <div class="text-center pd-y-12 bg-light" style="border-radius: 0 0 12px 12px; border-top: 1px solid #e2e8f0;">
                            <?php if (isset($_SESSION["rol_id"]) && (int)$_SESSION["rol_id"] === 2) { ?>
                                <a href="../AdminMntReportes/" class="tx-12 tx-bold text-primary" style="text-decoration: none;">Ver todas las notificaciones <i class="fa fa-angle-right ml-1"></i></a>
                            <?php } else { ?>
                                <a href="../UsuPortal/#seccion-programadas" class="tx-12 tx-bold text-primary" style="text-decoration: none;">Ver capacitaciones programadas <i class="fa fa-angle-right ml-1"></i></a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <!-- ===================================== -->

                <!-- Perfil Dropdown -->
                <div class="dropdown">
                    <a href="#" class="profile-trigger" data-toggle="dropdown">
                        <span class="profile-name hidden-md-down">
                            <?php echo $_SESSION["usu_nom"] ?>
                        </span>
                        
                        <div class="profile-avatar-small">
                            <i class="fa fa-user"></i>
                            <span class="status-dot"></span>
                        </div>
                    </a>

                    <input type="hidden" id="usu_idx" value="<?php echo $_SESSION["usu_id"] ?>">
                    <input type="hidden" id="rol_idx" value="<?php echo $_SESSION["rol_id"] ?>">
                    <input type="hidden" id="org_idx" value="<?php echo isset($_SESSION["org_id"]) ? $_SESSION["org_id"] : ''; ?>">

                    <div class="dropdown-menu dropdown-menu-premium">
                        <div class="pd-x-15 pd-y-10 hidden-sm-up">
                            <span class="d-block tx-11 tx-uppercase tx-bold tx-primary mg-b-5">Rol Activo:</span>
                            <span class="tx-13 tx-bold tx-gray-800">
                                <?php echo $roles[$_SESSION["rol_id"]] ?? "Desconocido"; ?>
                            </span>
                            <hr>
                        </div>
                        
                        <ul class="list-unstyled mb-0">
                            <li>
                                <a href="../UsuPerfil/">
                                    <i class="icon ion-ios-person-outline"></i> Mi Perfil
                                </a>
                            </li>
                            <hr>
                            <li>
                                <a href="../html/Logout.php" class="text-danger">
                                    <i class="icon ion-power text-danger"></i> Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<audio id="sonido_notificacion" src="../../public/sounds/notificacion.mp3" preload="auto"></audio>