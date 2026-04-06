<?php require_once __DIR__ . '/../config/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= h(APP_NAME) ?></title>

  <link rel="stylesheet" href="/church-webapp/public/assets/bootstrap/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/church-webapp/public/assets/bootstrap-icons/bootstrap-icons.css" />
  <link rel="stylesheet" href="/church-webapp/public/assets/app.css" />
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="/church-webapp/public/index.php">
      <i class="bi bi-globe2 me-1"></i><?= h(APP_NAME) ?>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/church-webapp/public/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/church-webapp/public/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/church-webapp/public/messages/new.php">Message</a></li>
        <li class="nav-item"><a class="nav-link" href="/church-webapp/public/contact.php">Contact</a></li>
      </ul>

      <ul class="navbar-nav">
        <?php if (is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="/church-webapp/public/messages/my.php">My Messages</a></li>
          <?php if (is_admin()): ?>
            <li class="nav-item"><a class="nav-link" href="/church-webapp/public/admin/index.php">Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="btn btn-outline-light ms-lg-2" href="/church-webapp/public/auth/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-outline-light" href="/church-webapp/public/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-warning ms-lg-2" href="/church-webapp/public/auth/signup.php">Sign up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="flex-grow-1">
