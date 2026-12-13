<?php /* Where the phone app opens when nobody is signed in (AppController::start). */ ?>
<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>Solid Desert</title>
  <link rel="icon" type="image/png" href="<?= asset('assets/images/app/icon-192.png') ?>">
  <link href="<?= asset('dist/css/style.min.css') ?>" rel="stylesheet">
  <?php require ROOT_PATH . '/app/Views/partials/app_head.php'; ?>
  <style>
    body { background: #f4f6f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
    .start { width: 100%; max-width: 360px; text-align: center; }
    .start img { width: 96px; height: 96px; border-radius: 22px; }
    .start .btn { padding: 14px; font-size: 16px; }
  </style>
</head>
<body>
  <main class="start">
    <img src="<?= asset('assets/images/app/icon-192.png') ?>" alt="">
    <h1 class="h3 mt-3 mb-1">Solid Desert</h1>
    <p class="text-muted mb-4">How would you like to sign in?</p>
    <a class="btn btn-info d-block w-100 mb-3" href="<?= url('/login') ?>">Staff sign in</a>
    <a class="btn btn-outline-info d-block w-100 mb-3" href="<?= url('/portal/login') ?>">Client sign in</a>
    <?php require ROOT_PATH . '/app/Views/partials/app_install.php'; ?>
  </main>
</body>
</html>
