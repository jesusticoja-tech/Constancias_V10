<?php
    ob_start(); 
    require_once("../config/conexion.php");
    Conectar::requerirSesion();
    require_once("../models/Dashboard.php");
    $dashboard = new Dashboard();

    // ========================================================
    // 1. OBTENCIÓN DE DATOS GLOBALES PARA EL DASHBOARD (GRÁFICOS)
    // ========================================================
    if (isset($_GET["op"]) && $_GET["op"] == "get_global_data") {
        $anio = isset($_POST["anio"]) ? $_POST["anio"] : "TODOS";
        $semestre = isset($_POST["semestre"]) ? $_POST["semestre"] : "TODOS";
        $mes = isset($_POST["mes"]) ? $_POST["mes"] : "TODOS";
        $condicion = isset($_POST["condicion"]) ? $_POST["condicion"] : "TODOS";

        $datos = $dashboard->get_global_data($anio, $semestre, $mes, $condicion);

        if (isset($datos["error"])) {
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array("error" => $datos["error"]));
            exit();
        }

        $nombresMeses = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];

        $dep_nombres = []; $dep_capacitados = []; $dep_no_capacitados = [];
        if (!empty($datos["timeline"])) {
            foreach ($datos["timeline"] as $row) {
                $dep_nombres[] = strlen($row['departamento']) > 28 ? substr($row['departamento'], 0, 28) . '...' : $row['departamento'];
                $dep_capacitados[] = (int)$row['capacitados'];
                $dep_no_capacitados[] = (int)max(0, $row['no_capacitados']);
            }
        }

        $asist_meses_total = []; $asist_val_total = [];
        if (!empty($datos["asistencias_mes_total"])) {
            foreach ($datos["asistencias_mes_total"] as $row) {
                $m = (int)$row['mes'];
                $asist_meses_total[] = ($m >= 1 && $m <= 12) ? $nombresMeses[$m - 1] : "S/F";
                $asist_val_total[] = (int)$row['total'];
            }
        }

        $asist_meses_unico = []; $asist_val_unico = [];
        if (!empty($datos["asistencias_mes_unico"])) {
            foreach ($datos["asistencias_mes_unico"] as $row) {
                $m = (int)$row['mes'];
                $asist_meses_unico[] = ($m >= 1 && $m <= 12) ? $nombresMeses[$m - 1] : "S/F";
                $asist_val_unico[] = (int)$row['total'];
            }
        }

        $cursos_mes_labels = []; $cursos_mes_total = [];
        if (!empty($datos["cursos_mes"])) {
            foreach ($datos["cursos_mes"] as $row) {
                $m = (int)$row['mes'];
                $cursos_mes_labels[] = ($m >= 1 && $m <= 12) ? $nombresMeses[$m - 1] : "S/F";
                $cursos_mes_total[] = (int)$row['cantidad'];
            }
        }

        $c_meses = []; $c_total = [];
        if (!empty($datos["constancias"])) {
            foreach ($datos["constancias"] as $row) {
                $m = (int)$row['mes'];
                $c_meses[] = ($m >= 1 && $m <= 12) ? $nombresMeses[$m - 1] : "S/F";
                $c_total[] = (int)$row['total'];
            }
        }

        $cert_meses = []; $cert_total = [];
        if (!empty($datos["certificados"])) {
            foreach ($datos["certificados"] as $row) {
                $m = (int)$row['mes'];
                $cert_meses[] = ($m >= 1 && $m <= 12) ? $nombresMeses[$m - 1] : "S/F";
                $cert_total[] = (int)$row['total'];
            }
        }

        $mod_cat = []; $mod_val = [];
        if (!empty($datos["modalidad"])) {
            foreach ($datos["modalidad"] as $row) {
                $mod_cat[] = $row['mod_nombre'];
                $mod_val[] = (int)$row['cantidad'];
            }
        }

        $cond_cat = []; $cond_cap = []; $cond_nocap = [];
        if (!empty($datos["condicion"])) {
            foreach ($datos["condicion"] as $row) {
                $cond_cat[] = $row['condicion'];
                $cond_cap[] = (int)$row['capacitados'];
                $cond_nocap[] = (int)$row['no_capacitados'];
            }
        }

        $grupo_cat = []; $grupo_cap = []; $grupo_nocap = [];
        if (!empty($datos["grupo_ocupacional"])) {
            foreach ($datos["grupo_ocupacional"] as $row) {
                $grupo_cat[] = $row['grupo'];
                $grupo_cap[] = (int)$row['capacitados'];
                $grupo_nocap[] = (int)$row['no_capacitados'];
            }
        }

        $tipo_accion_cat = []; $tipo_accion_val = [];
        if (!empty($datos["tipo_accion"])) {
            foreach ($datos["tipo_accion"] as $row) {
                $tipo_accion_cat[] = $row['tipo_accion'];
                $tipo_accion_val[] = (int)$row['cantidad'];
            }
        }

        $prio_cat = []; $prio_val = [];
        if (!empty($datos["prioridad"])) {
            foreach ($datos["prioridad"] as $row) {
                $prio_cat[] = $row['prioridad'];
                $prio_val[] = (int)$row['cantidad'];
            }
        }

        $sexo_cat = []; $sexo_val = [];
        if (!empty($datos["sexo"])) {
            foreach ($datos["sexo"] as $row) {
                $sexo_cat[] = $row['sexo'];
                $sexo_val[] = (int)$row['cantidad'];
            }
        }

        $top_temas_cat = []; $top_temas_val = [];
        if (!empty($datos["top_temas"])) {
            foreach ($datos["top_temas"] as $row) {
                $nombreTema = $row['tema'];
                $top_temas_cat[] = strlen($nombreTema) > 38 ? substr($nombreTema, 0, 38) . '...' : $nombreTema;
                $top_temas_val[] = (int)$row['participantes_unicos'];
            }
        }

        $dep_cat = []; $dep_val = [];
        if (!empty($datos["departamentos"])) {
            foreach ($datos["departamentos"] as $row) {
                $dep_cat[] = $row['organo_unidad'];
                $dep_val[] = (float)$row['inversion'];
            }
        }

        $presupuestoTotal = (float)($datos["kpis"]["presupuesto_total"] ?? 0);
        $presupuestoEjecutado = (float)($datos["kpis"]["presupuesto_ejecutado"] ?? 0);

        $response = array(
            "kpis" => array(
                "total_cursos" => (int)($datos["kpis"]["total_cursos"] ?? 0),
                "ejecutados" => (int)($datos["kpis"]["ejecutados"] ?? 0),
                "cursos_pendientes" => (int)($datos["kpis"]["cursos_pendientes"] ?? 0),
                "presupuesto_total" => $presupuestoTotal,
                "presupuesto_ejecutado" => $presupuestoEjecutado,
                "presupuesto_pendiente" => max(0, $presupuestoTotal - $presupuestoEjecutado),
                "participantes" => (int)($datos["kpis"]["participantes"] ?? 0),
                "participantes_unicos" => (int)($datos["kpis"]["participantes_unicos"] ?? 0),
                "horas_ejecutadas" => (float)($datos["kpis"]["horas_ejecutadas"] ?? 0),
                "horas_programadas" => (float)($datos["kpis"]["horas_programadas"] ?? 0),
                "temas_concluidos" => (int)($datos["kpis"]["temas_concluidos"] ?? 0),
                "temas_planificados" => (int)($datos["kpis"]["temas_planificados"] ?? 0),
                "temas_cancelados" => (int)($datos["kpis"]["temas_cancelados"] ?? 0)
            ),
            "charts" => array(
                "timeline" => array("departamentos" => $dep_nombres, "capacitados" => $dep_capacitados, "no_capacitados" => $dep_no_capacitados),
                "asistencias_mes" => array(
                    "meses_total" => $asist_meses_total, "valores_total" => $asist_val_total,
                    "meses_unico" => $asist_meses_unico, "valores_unico" => $asist_val_unico
                ),
                "cursos_mes" => array("meses" => $cursos_mes_labels, "total" => $cursos_mes_total),
                "constancias" => array("meses" => $c_meses, "emitidas" => $c_total),
                "certificados" => array("meses" => $cert_meses, "emitidas" => $cert_total),
                "modalidad" => array("categorias" => $mod_cat, "valores" => $mod_val),
                "condicion" => array("categorias" => $cond_cat, "capacitados" => $cond_cap, "no_capacitados" => $cond_nocap),
                "grupo_ocupacional" => array("categorias" => $grupo_cat, "capacitados" => $grupo_cap, "no_capacitados" => $grupo_nocap),
                "tipo_accion" => array("categorias" => $tipo_accion_cat, "valores" => $tipo_accion_val),
                "prioridad" => array("categorias" => $prio_cat, "valores" => $prio_val),
                "evaluaciones" => $datos["evaluaciones"],
                "sexo" => array("categorias" => $sexo_cat, "valores" => $sexo_val),
                "top_temas" => array("temas" => $top_temas_cat, "participantes" => $top_temas_val),
                "departamentos" => array("departamentos" => $dep_cat, "inversion" => $dep_val),
                "resumen_departamentos" => $datos["resumen_departamentos"],
                "metas" => $datos["metas"],
                "gauges" => $datos["gauges"]
            ),
            "filtros" => array(
                "condiciones" => $datos["condiciones_disponibles"] ?? []
            )
        );

        ob_clean(); 
        header('Content-Type: application/json; charset=utf-8'); 
        echo json_encode($response);
        exit();
    }

    // ========================================================
    // 2. EXPORTACIÓN DEL EXCEL MULTI-HOJA (XML SPREADSHEET)
    // ========================================================
    if (isset($_GET["op"]) && $_GET["op"] == "exportar_personal_excel") {
        
        $anio = isset($_GET["anio"]) ? $_GET["anio"] : "TODOS";
        $semestre = isset($_GET["semestre"]) ? $_GET["semestre"] : "TODOS";
        $mes = isset($_GET["mes"]) ? $_GET["mes"] : "TODOS";
        $condicion = isset($_GET["condicion"]) ? $_GET["condicion"] : "TODOS";

        $datosGlobales = $dashboard->get_global_data($anio, $semestre, $mes, $condicion);
        $datosPersonal = $dashboard->get_personal_excel($anio, $semestre, $mes, $condicion);
        
        // Obtenemos los datos para la nueva hoja
        $datosTemas = $dashboard->get_temas_condicion_excel($anio, $semestre, $mes, $condicion);

        ob_clean();
        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=Reporte_Gerencial_PDP_" . date('Ymd_His') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Construcción del documento XML Spreadsheet 2003
        echo '<?xml version="1.0" encoding="utf-8"?>' . "\n";
        echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
        echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" ';
        echo 'xmlns:o="urn:schemas-microsoft-com:office:office" ';
        echo 'xmlns:x="urn:schemas-microsoft-com:office:excel" ';
        echo 'xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet" ';
        echo 'xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n";
        
        // ==============================
        // CONFIGURACIÓN DE ESTILOS
        // ==============================
        echo '<Styles>
                <Style ss:ID="Default" ss:Name="Normal">
                    <Alignment ss:Vertical="Bottom"/>
                    <Font ss:FontName="Calibri" ss:Size="11" ss:Color="#000000"/>
                </Style>
                <Style ss:ID="Title">
                    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
                    <Font ss:FontName="Calibri" ss:Size="16" ss:Bold="1" ss:Color="#FFFFFF"/>
                    <Interior ss:Color="#0F172A" ss:Pattern="Solid"/>
                </Style>
                <Style ss:ID="Filters">
                    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
                    <Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#334155"/>
                    <Interior ss:Color="#F1F5F9" ss:Pattern="Solid"/>
                </Style>
                
                <!-- Cabeceras Principales -->
                <Style ss:ID="S1Head">
                    <Font ss:FontName="Calibri" ss:Size="12" ss:Bold="1" ss:Color="#FFFFFF"/>
                    <Interior ss:Color="#005C97" ss:Pattern="Solid"/>
                </Style>
                <Style ss:ID="S2Head">
                    <Font ss:FontName="Calibri" ss:Size="12" ss:Bold="1" ss:Color="#FFFFFF"/>
                    <Interior ss:Color="#B91C1C" ss:Pattern="Solid"/>
                </Style>
                <Style ss:ID="S3Head">
                    <Font ss:FontName="Calibri" ss:Size="12" ss:Bold="1" ss:Color="#FFFFFF"/>
                    <Interior ss:Color="#D97706" ss:Pattern="Solid"/>
                </Style>
                <Style ss:ID="S4Head">
                    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
                    <Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders>
                    <Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/>
                    <Interior ss:Color="#1E293B" ss:Pattern="Solid"/>
                </Style>

                <!-- Cajas de Valor (Azul, Verde, Naranja, Indigo) -->
                <Style ss:ID="C1Head"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Bold="1" ss:Color="#0369A1"/><Interior ss:Color="#E0F2FE" ss:Pattern="Solid"/></Style>
                <Style ss:ID="C1Val"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Size="16" ss:Bold="1"/></Style>
                
                <Style ss:ID="C2Head"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Bold="1" ss:Color="#047857"/><Interior ss:Color="#D1FAE5" ss:Pattern="Solid"/></Style>
                <Style ss:ID="C2Val"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Size="16" ss:Bold="1"/></Style>

                <Style ss:ID="C3Head"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Bold="1" ss:Color="#B45309"/><Interior ss:Color="#FEF3C7" ss:Pattern="Solid"/></Style>
                <Style ss:ID="C3Val"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Size="16" ss:Bold="1"/></Style>

                <Style ss:ID="C4Head"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Bold="1" ss:Color="#4338CA"/><Interior ss:Color="#E0E7FF" ss:Pattern="Solid"/></Style>
                <Style ss:ID="C4Val"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Size="16" ss:Bold="1"/></Style>

                <Style ss:ID="CMetaHead"><Alignment ss:Horizontal="Center" ss:WrapText="1"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Bold="1" ss:Color="#B91C1C"/><Interior ss:Color="#FEE2E2" ss:Pattern="Solid"/></Style>
                <Style ss:ID="CMetaVal"><Alignment ss:Horizontal="Center" ss:WrapText="1"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Size="14" ss:Bold="1" ss:Color="#7F1D1D"/></Style>

                <!-- Padrón Detallado -->
                <Style ss:ID="BordNormal"><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders></Style>
                <Style ss:ID="BordCenter"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders></Style>
                
                <Style ss:ID="BordNumber">
                    <Alignment ss:Horizontal="Center"/>
                    <Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders>
                    <NumberFormat ss:Format="@"/>
                </Style>
                
                <Style ss:ID="Capacitado"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Bold="1" ss:Color="#047857"/><Interior ss:Color="#D1FAE5" ss:Pattern="Solid"/></Style>
                
                <Style ss:ID="NoCapacitado"><Alignment ss:Horizontal="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:Bold="1" ss:Color="#E11D48"/><Interior ss:Color="#FFE4E6" ss:Pattern="Solid"/></Style>
              </Styles>' . "\n";

        // ==============================
        // HOJA 1: RESUMEN GERENCIAL
        // ==============================
        echo '<Worksheet ss:Name="Resumen Gerencial">' . "\n";
        echo '<Table>' . "\n";
        echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>';
        
        $filtroTexto = "AÑO DE GESTIÓN: $anio | SEMESTRE: $semestre | MES: $mes | CONDICIÓN LABORAL: $condicion";

        echo '<Row ss:Height="25"><Cell ss:MergeAcross="5" ss:StyleID="Title"><Data ss:Type="String">DASHBOARD ANALÍTICO GLOBAL (PDP) - HOSPITAL SJL</Data></Cell></Row>';
        echo '<Row ss:Height="20"><Cell ss:MergeAcross="5" ss:StyleID="Filters"><Data ss:Type="String">FILTROS DE BÚSQUEDA APLICADOS: ' . htmlspecialchars($filtroTexto) . '</Data></Cell></Row>';
        echo '<Row><Cell></Cell></Row>';

        // ---- BLOQUE 1: KPIs Principales ----
        $kpis = $datosGlobales['kpis'] ?? [];
        echo '<Row ss:Height="20"><Cell ss:MergeAcross="5" ss:StyleID="S1Head"><Data ss:Type="String">1. INDICADORES PRINCIPALES (KPIs)</Data></Cell></Row>';
        echo '<Row ss:Height="20">';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="C1Head"><Data ss:Type="String">CURSOS PLANIFICADOS</Data></Cell>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="C2Head"><Data ss:Type="String">CURSOS EJECUTADOS</Data></Cell>';
        echo '<Cell ss:StyleID="C3Head"><Data ss:Type="String">PRESUPUESTO EJECUTADO</Data></Cell>';
        echo '<Cell ss:StyleID="C4Head"><Data ss:Type="String">ASISTENCIAS TOTALES</Data></Cell>';
        echo '</Row>';
        echo '<Row ss:Height="30">';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="C1Val"><Data ss:Type="Number">' . ($kpis['total_cursos'] ?? 0) . '</Data></Cell>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="C2Val"><Data ss:Type="Number">' . ($kpis['ejecutados'] ?? 0) . '</Data></Cell>';
        echo '<Cell ss:StyleID="C3Val"><Data ss:Type="String">S/ ' . number_format($kpis['presupuesto_ejecutado'] ?? 0, 2) . '</Data></Cell>';
        echo '<Cell ss:StyleID="C4Val"><Data ss:Type="Number">' . ($kpis['participantes'] ?? 0) . '</Data></Cell>';
        echo '</Row>';
        echo '<Row><Cell></Cell></Row>';

        // ---- BLOQUE 2: Metas SERVIR ----
        $metas = $datosGlobales['metas'] ?? [];
        echo '<Row ss:Height="20"><Cell ss:MergeAcross="5" ss:StyleID="S2Head"><Data ss:Type="String">2. PROGRAMACIÓN DE METAS FÍSICAS (NORMATIVA SERVIR)</Data></Cell></Row>';
        echo '<Row ss:Height="25">';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="CMetaHead"><Data ss:Type="String">PERSONAL CAPACITADO (MÍN. 6 HRS)</Data></Cell>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="CMetaHead"><Data ss:Type="String">CAPACITADOS POR COMPETENCIA (MÍN 1 CRÉDITO)</Data></Cell>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="CMetaHead"><Data ss:Type="String">PERSONAL CON PASANTÍAS</Data></Cell>';
        echo '</Row>';
        echo '<Row ss:Height="40">';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="CMetaVal"><Data ss:Type="String">' . ($metas['meta1_pct'] ?? 0) . '%&#10;(' . ($metas['meta1_qty'] ?? 0) . ' Trabajadores)</Data></Cell>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="CMetaVal"><Data ss:Type="String">' . ($metas['meta2_pct'] ?? 0) . '%&#10;(' . ($metas['meta2_qty'] ?? 0) . ' Trabajadores)</Data></Cell>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="CMetaVal"><Data ss:Type="String">' . ($metas['meta3_pct'] ?? 0) . '%&#10;(' . ($metas['meta3_qty'] ?? 0) . ' Trabajadores)</Data></Cell>';
        echo '</Row>';
        echo '<Row><Cell></Cell></Row>';

        // ---- BLOQUE 3: Top Inversión ----
        echo '<Row ss:Height="20"><Cell ss:MergeAcross="5" ss:StyleID="S3Head"><Data ss:Type="String">3. RESUMEN DE INVERSIÓN EJECUTADA POR DEPARTAMENTO (TOP 10)</Data></Cell></Row>';
        echo '<Row ss:Height="20">';
        echo '<Cell ss:MergeAcross="3" ss:StyleID="C3Head"><Data ss:Type="String">DEPARTAMENTO / UNIDAD ORGÁNICA</Data></Cell>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="C3Head"><Data ss:Type="String">INVERSIÓN TOTAL (S/)</Data></Cell>';
        echo '</Row>';

        if (!empty($datosGlobales["departamentos"])) {
            foreach ($datosGlobales["departamentos"] as $dep) {
                echo '<Row>';
                echo '<Cell ss:MergeAcross="3" ss:StyleID="BordNormal"><Data ss:Type="String">' . htmlspecialchars($dep['organo_unidad']) . '</Data></Cell>';
                echo '<Cell ss:MergeAcross="1" ss:StyleID="BordCenter"><Data ss:Type="String">S/ ' . number_format($dep['inversion'], 2) . '</Data></Cell>';
                echo '</Row>';
            }
        } else {
            echo '<Row><Cell ss:MergeAcross="5" ss:StyleID="BordCenter"><Data ss:Type="String">No hay datos registrados</Data></Cell></Row>';
        }

        echo '</Table>' . "\n";
        echo '</Worksheet>' . "\n";

        // ==============================
        // HOJA 2: PADRÓN DE PERSONAL
        // ==============================
        echo '<Worksheet ss:Name="Padrón Detallado">' . "\n";
        echo '<Table>' . "\n";
        echo '<Column ss:AutoFitWidth="0" ss:Width="70"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="250"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="280"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="200"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="140"/>';
        echo '<Column ss:AutoFitWidth="0" ss:Width="120"/>';

        echo '<Row ss:Height="25"><Cell ss:MergeAcross="7" ss:StyleID="S4Head"><Data ss:Type="String">PADRÓN GENERAL DE SERVIDORES Y ESTADO DE CAPACITACIÓN</Data></Cell></Row>';
        
        echo '<Row ss:Height="25">';
        $headers = ['DNI', 'NOMBRES Y APELLIDOS', 'DEPARTAMENTO / UNIDAD', 'CONDICION LABORAL', 'GRUPO OCUPACIONAL', 'CARGO FUNCIONAL', 'ESTADO', 'N° CURSOS ASISTIDOS'];
        foreach($headers as $h) {
            echo '<Cell ss:StyleID="S4Head"><Data ss:Type="String">' . $h . '</Data></Cell>';
        }
        echo '</Row>';

        if (!isset($datosPersonal["error"])) {
            foreach ($datosPersonal as $row) {
                $isCapacitado = ($row['estado_capacitacion'] === 'CAPACITADO');
                $styleEstado = $isCapacitado ? 'Capacitado' : 'NoCapacitado'; 

                echo '<Row>';
                echo '<Cell ss:StyleID="BordNumber"><Data ss:Type="String">' . htmlspecialchars($row['dni']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordNormal"><Data ss:Type="String">' . htmlspecialchars($row['nombres']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordNormal"><Data ss:Type="String">' . htmlspecialchars($row['departamento']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="String">' . htmlspecialchars($row['condicion']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="String">' . htmlspecialchars($row['grupo']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordNormal"><Data ss:Type="String">' . htmlspecialchars($row['cargo']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="' . $styleEstado . '"><Data ss:Type="String">' . $row['estado_capacitacion'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="Number">' . $row['cantidad_cursos'] . '</Data></Cell>';
                echo '</Row>' . "\n";
            }
        } else {
            echo '<Row><Cell ss:MergeAcross="7" ss:StyleID="BordCenter"><Data ss:Type="String">Error: ' . htmlspecialchars($datosPersonal["error"]) . '</Data></Cell></Row>';
        }

        echo '</Table>' . "\n";
        echo '</Worksheet>' . "\n";
        
        // ==============================
        // HOJA 3: ASISTENCIA POR TEMA Y CONDICIÓN (NUEVA)
        // ==============================
        echo '<Worksheet ss:Name="Asistencia por Tema">' . "\n";
        echo '<Table>' . "\n";
        echo '<Column ss:AutoFitWidth="0" ss:Width="80"/>';  // Año
        echo '<Column ss:AutoFitWidth="0" ss:Width="130"/>'; // Mes
        echo '<Column ss:AutoFitWidth="0" ss:Width="350"/>'; // Tema
        echo '<Column ss:AutoFitWidth="0" ss:Width="250"/>'; // Departamento / Unidad
        echo '<Column ss:AutoFitWidth="0" ss:Width="90"/>';  // N° Sesiones
        echo '<Column ss:AutoFitWidth="0" ss:Width="110"/>'; // Nombrado
        echo '<Column ss:AutoFitWidth="0" ss:Width="150"/>'; // Plazo Indeterminado
        echo '<Column ss:AutoFitWidth="0" ss:Width="150"/>'; // Plazo Determinado
        echo '<Column ss:AutoFitWidth="0" ss:Width="110"/>'; // Plazo Fijo
        echo '<Column ss:AutoFitWidth="0" ss:Width="120"/>'; // Total

        // MergeAcross=9 porque ahora tenemos 10 columnas en total (del 0 al 9)
        echo '<Row ss:Height="25"><Cell ss:MergeAcross="9" ss:StyleID="S4Head"><Data ss:Type="String">CONSOLIDADO DE ASISTENCIA POR TEMA SEGÚN CONDICIÓN LABORAL</Data></Cell></Row>';
        
        echo '<Row ss:Height="30">';
        $headersTema = ['AÑO', 'MES PROGRAMADO', 'TEMA / CAPACITACIÓN', 'DEPARTAMENTO / UNIDAD ORGANIZADORA', 'N° SESIONES', 'NOMBRADO', 'CAS INDETERMINADO', 'CAS DETERMINADO', 'CAS PLAZO FIJO', 'TOTAL ASISTENTES'];
        foreach($headersTema as $h) {
            echo '<Cell ss:StyleID="S4Head"><Data ss:Type="String">' . $h . '</Data></Cell>';
        }
        echo '</Row>';

        $mesesTexto = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

        if (!isset($datosTemas["error"]) && is_array($datosTemas)) {
            foreach ($datosTemas as $row) {
                
                $anioFila = !empty($row['anio_prog']) ? $row['anio_prog'] : 'S/F';
                
                // Mapeo inteligente del Mes
                $mesNum = $row['mes_prog'];
                $mesFila = 'S/F';
                if (is_numeric($mesNum) && $mesNum >= 1 && $mesNum <= 12) {
                    $mesFila = strtoupper($mesesTexto[(int)$mesNum - 1]);
                }

                echo '<Row>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="String">' . htmlspecialchars($anioFila) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="String">' . htmlspecialchars($mesFila) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordNormal"><Data ss:Type="String">' . htmlspecialchars($row['tema']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordNormal"><Data ss:Type="String">' . htmlspecialchars($row['departamento_org']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="Number">' . $row['num_sesiones'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="Number">' . $row['nombrado'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="Number">' . $row['indeterminado'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="Number">' . $row['determinado'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="BordCenter"><Data ss:Type="Number">' . $row['fijo'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="C1Val"><Data ss:Type="Number">' . $row['total'] . '</Data></Cell>';
                echo '</Row>' . "\n";
            }
        } else {
            echo '<Row><Cell ss:MergeAcross="9" ss:StyleID="BordCenter"><Data ss:Type="String">No se encontraron registros de asistencia válidos</Data></Cell></Row>';
        }

        echo '</Table>' . "\n";
        echo '</Worksheet>' . "\n";

        // Cierre Final del Excel
        echo '</Workbook>';
        exit();
    }
?>