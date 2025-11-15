<?php
require_once __DIR__ . '/auth.php';
$config = require __DIR__ . '/config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($config['app_name']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/css/styles.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/js/app.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="/dashboard.php"><?= htmlspecialchars($config['app_name']) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/projects.php">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="/tasks.php">Tasks</a></li>
        <li class="nav-item"><a class="nav-link" href="/boq.php">BOQ</a></li>
        <li class="nav-item"><a class="nav-link" href="/dpr.php">DPR</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Materials</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/materials.php">Material Requests</a></li>
            <li><a class="dropdown-item" href="/purchase_orders.php">Purchase Orders</a></li>
            <li><a class="dropdown-item" href="/stock.php">Stock</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Workforce</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/workforce.php">Workforce</a></li>
            <li><a class="dropdown-item" href="/attendance.php">Attendance</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="/equipment.php">Equipment</a></li>
        <li class="nav-item"><a class="nav-link" href="/vendors.php">Vendors</a></li>
        <li class="nav-item"><a class="nav-link" href="/financials.php">Financials</a></li>
        <li class="nav-item"><a class="nav-link" href="/reports.php">Reports</a></li>
        <?php if (has_role('Admin')): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Admin</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/admin/clients.php">Clients</a></li>
              <li><a class="dropdown-item" href="/admin/users.php">Users</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if (current_user()): ?>
          <li class="nav-item"><span class="navbar-text me-2"><?= htmlspecialchars(current_user()['name']) ?> (<?= htmlspecialchars(current_user()['role']) ?>)</span></li>
          <li class="nav-item"><a class="nav-link" href="/logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container-fluid">
