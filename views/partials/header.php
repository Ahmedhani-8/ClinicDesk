<?php $pageTitle = $pageTitle ?? APP_NAME; $useDataTables = $useDataTables ?? false; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo assetUrl('plugins/fontawesome-free/css/all.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo assetUrl('plugins/icheck-bootstrap/icheck-bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo assetUrl('plugins/overlayScrollbars/css/OverlayScrollbars.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo assetUrl('dist/css/adminlte.min.css'); ?>">
    <?php if ($useDataTables): ?>
        <link rel="stylesheet" href="<?php echo assetUrl('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css'); ?>">
    <?php endif; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed<?php echo !Auth::check() ? ' login-page' : ''; ?>">
<?php if (Auth::check()): ?>
<div class="wrapper">
    <?php require_once __DIR__ . '/navbar.php'; ?>
    <?php require_once __DIR__ . '/sidebar.php'; ?>
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><?php echo htmlspecialchars($pageTitle); ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="index.php?page=dashboard&action=index">Home</a></li>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars(ucfirst($_GET['page'] ?? 'dashboard')); ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">
                <?php require_once __DIR__ . '/alerts.php'; ?>
<?php else: ?>
<div class="login-box">
    <?php require_once __DIR__ . '/alerts.php'; ?>
<?php endif; ?>
