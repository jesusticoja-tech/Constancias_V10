<?php
if (isset($_SESSION["rol_id"])) {
    $rolActual = (int)$_SESSION["rol_id"];
    $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
    if ($rolActual === 1 && preg_match('#/(?!AdminCalendario/)(Admin[^/]*|Dashboard|UsuJefe[^/]*)/#i', $scriptPath)) {
        header("Location: ../UsuPortal/");
        exit();
    }
    if ($rolActual === 3 && preg_match('#/(AdminMnt[^/]*|AdminOrganigrama|AdminDetalle[^/]*|Dashboard)/#i', $scriptPath)) {
        header("Location: ../UsuJefe/");
        exit();
    }
}
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#005c97">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="format-detection" content="telephone=no">
<meta name="csrf-token" content="<?php echo htmlspecialchars(Conectar::csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:site" content="@themepixels">
<meta name="twitter:creator" content="@themepixels">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Bracket">
<meta name="twitter:description" content="Premium Quality and Responsive UI for Dashboard.">
<meta name="twitter:image" content="http://themepixels.me/bracket/img/bracket-social.png">
<meta property="og:url" content="http://themepixels.me/bracket">
<meta property="og:title" content="Bracket">
<meta property="og:description" content="Premium Quality and Responsive UI for Dashboard.">
<meta property="og:image" content="http://themepixels.me/bracket/img/bracket-social.png">
<meta property="og:image:secure_url" content="http://themepixels.me/bracket/img/bracket-social.png">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="600">
<meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
<meta name="author" content="ThemePixels">

<link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
<link href="../../public/lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
<link href="../../public/lib/jquery-switchbutton/jquery.switchButton.css" rel="stylesheet">


<link href="../../public/lib/datatables/jquery.dataTables.css" rel="stylesheet">
<link href="../../public/datatables/buttons.dataTables.min.css" rel="stylesheet"/>

<link href="../../public/lib/select2/css/select2.min.css" rel="stylesheet">

<link href="../../public/css/bracket.css" rel="stylesheet">
<link href="../../public/css/responsive-global.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/responsive-global.css'); ?>" rel="stylesheet">
<link href="../../public/css/hsjl-ui.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/hsjl-ui.css'); ?>" rel="stylesheet">