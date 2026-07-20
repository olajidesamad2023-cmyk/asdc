<?php if (!isset($adminPageTitle)) $adminPageTitle = 'Dashboard'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($adminPageTitle) ?> | Admin | <?= e(SITE_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php include __DIR__ . '/admin-sidebar.php'; ?>
  <div class="admin-main">
    <div class="admin-topbar">
      <div style="display:flex;align-items:center;gap:14px;">
        <button class="mobile-toggle" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
        <h1><?= e($adminPageTitle) ?></h1>
      </div>
      <div class="admin-user">
        <span><?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
        <div class="av"><?= e(strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1))) ?></div>
      </div>
    </div>
    <div class="admin-content">
