<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Complaint Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="/cms/index.php">Complaint Management System</a>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav ms-auto">
        <?php if (!empty($_SESSION['user'])): ?>
          <li class="nav-item"><a class="nav-link" href="/cms/user/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/cms/logout.php">Logout</a></li>
        <?php elseif (!empty($_SESSION['admin'])): ?>
          <li class="nav-item"><a class="nav-link" href="/cms/admin/dashboard.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="/cms/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/cms/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/cms/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mb-5">
