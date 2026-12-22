<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Gestión de Organigrama | Hospital SJL</title>

    <style>
        body { background-color: #f4f7f9; }
        .br-mainpanel { padding: 20px 0 50px 0; }

        /* Estilos de los Paneles (Tarjetas) */
        .organigrama-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            height: calc(100vh - 220px); 
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .panel-header {
            padding: 1rem;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-title {
            font-size: 0.95rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #005c97;
            margin: 0;
            letter-spacing: 0.5px;
        }

        /* Lista interactiva (Cascada) */
        .panel-body {
            flex-grow: 1;
            overflow-y: auto;
            padding: 0;
            scrollbar-width: thin;
        }

        .list-group-custom .list-group-item {
            border: none;
            border-bottom: 1px solid #f1f5f9;
            padding: 12px 16px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.85rem;
            font-weight: 500;
            color: #334155;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .list-group-custom .list-group-item:hover {
            background-color: #f0f7ff;
            color: #005c97;
        }

        /* Estado seleccionado */
        .list-group-custom .list-group-item.active {
            background-color: #005c97;
            color: #ffffff;
            border-color: #005c97;
            font-weight: 600;
        }

        /* Botones de acción dentro del item */
        .item-actions button {
            background: transparent;
            border: none;
            color: inherit;
            opacity: 0.6;
            transition: opacity 0.2s;
            padding: 0 4px;
        }
        .item-actions button:hover { opacity: 1; }
        
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #94a3b8;
            text-align: center;
            padding: 2rem;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-xl-4">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1"><i class="fa fa-sitemap text-primary mr-2"></i>Gestión de Organigrama Estructural</h3>
                    <p class="text-muted mb-0">Gestione la estructura institucional agrupada en Departamentos y sus respectivos Equipos/Unidades Funcionales.</p>
                </div>
                <!-- Botón de Importar Excel alineado a la derecha en escritorio -->
                <div class="mt-3 mt-md-0">
                    <button type="button" class="btn btn-success shadow-sm rounded-pill" onclick="$('#modalcarga').modal('show');">
                        <i class="fa fa-file-excel-o mr-2"></i> Importar Excel
                    </button>
                </div>
            </div>

            <div class="row">
                
                <!-- PANEL 1: DEPARTAMENTOS / UNIDADES ORGANIZACIONALES -->
                <div class="col-12 col-lg-6 mb-4">
                    <div class="organigrama-panel">
                        <div class="panel-header">
                            <h6 class="panel-title">1. Departamento / Unidad Organizacional</h6>
                            <button class="btn btn-sm btn-primary shadow-sm" onclick="nuevo(1)" title="Nuevo Departamento">
                                <i class="fa fa-plus mr-1"></i> Añadir
                            </button>
                        </div>
                        <div class="panel-body">
                            <!-- Buscador local panel 1 -->
                            <div class="p-2 border-bottom bg-white">
                                <input type="text" class="form-control form-control-sm" id="searchNivel1" placeholder="Buscar en departamentos...">
                            </div>
                            <div class="list-group list-group-custom" id="listNivel1">
                                <div class="empty-state">
                                    <i class="fa fa-spinner fa-spin fa-2x mb-2"></i> Cargando...
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PANEL 2: UNIDADES FUNCIONALES / EQUIPOS -->
                <div class="col-12 col-lg-6 mb-4">
                    <div class="organigrama-panel">
                        <div class="panel-header">
                            <h6 class="panel-title">2. Unidades Funcionales y Equipos</h6>
                            <button class="btn btn-sm btn-info shadow-sm" id="btnNuevoNivel2" onclick="nuevo(2)" title="Nueva Unidad/Equipo" disabled>
                                <i class="fa fa-plus mr-1"></i> Añadir
                            </button>
                        </div>
                        <div class="panel-body">
                            <!-- Buscador local panel 2 -->
                            <div class="p-2 border-bottom bg-white">
                                <input type="text" class="form-control form-control-sm" id="searchNivel2" placeholder="Buscar en equipos..." disabled>
                            </div>
                            <div class="list-group list-group-custom" id="listNivel2">
                                <div class="empty-state">
                                    <i class="fa fa-arrow-left fa-2x mb-2"></i>
                                    <span>Seleccione un departamento a la izquierda para ver sus equipos.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
   
    <!-- Inclusión de los modales -->
    <?php require_once("modalmantenimiento.php"); ?>
    <?php require_once("modalcarga.php"); ?>

    <?php require_once("../html/MainJs.php"); ?>
    <script type="text/javascript" src="adminmntorganigrama.js"></script>
</body>
</html>

<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>