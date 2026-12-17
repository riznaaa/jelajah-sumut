<?php require_once __DIR__ . '/../config/app.php'; $pageTitle = $pageTitle ?? 'Jelajah Sumut'; ?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Jelajah Sumut</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom">
 <div class="container"><a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php"><span class="brand-mark"><i class="bi bi-geo-alt-fill"></i></span>Jelajah<span class="brand-accent">Sumut</span></a>
 <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
 <div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
 <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/destinations.php">Jelajahi Wisata</a></li>
 <?php if (!user() || user()['role']==='user'): ?>
 <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/ajukan.php">Ajukan Destinasi</a></li>
 <?php endif; ?>
 <?php if (user()): ?>
   <?php if (user()['role']==='user'): ?><li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pengajuan-saya.php">Pengajuan Saya</a></li><?php endif; ?>
   <?php if (user()['role']==='admin'): ?><li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/index.php">Panel Administrator</a></li><?php endif; ?>

   <li class="nav-item"><span class="nav-link small text-secondary"><?= e(user()['name']) ?></span></li>
   <li class="nav-item"><a class="btn btn-outline-dark btn-sm rounded-pill px-3" href="<?= BASE_URL ?>/logout.php">Keluar</a></li>
 <?php else: ?><li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Masuk</a></li><li class="nav-item"><a class="btn btn-primary rounded-pill px-4" href="<?= BASE_URL ?>/register.php">Daftar</a></li><?php endif; ?>
 </ul></div></div></nav>
<main>
