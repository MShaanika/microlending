<?php
use App\Core\Session;
use App\Services\TurnstileService;

$error = class_exists(Session::class) ? Session::flash('error') : null;
$success = class_exists(Session::class) ? Session::flash('success') : null;
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <title>Client Portal Login | Solid Desert</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="<?= asset('assets/images/favicon.png') ?>">
    <?php require VIEW_PATH . '/partials/app_head.php'; ?>
    <link href="<?= asset('dist/css/style.min.css') ?>" rel="stylesheet">
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <style>
        .preloader { display: flex; align-items: center; justify-content: center; }
    </style>
</head>

<body>
<div class="main-wrapper">

    <div class="preloader">
        <div class="spinner-border text-info" role="status"></div>
    </div>

    <div class="auth-wrapper d-flex no-block justify-content-center align-items-center"
         style="background:url('<?= asset('assets/images/background/login-register.jpg') ?>') no-repeat center center; background-size:cover; min-height:100vh;">

        <div class="auth-box p-4 bg-white rounded shadow">

            <div class="logo text-center">
                <img src="<?= asset('assets/images/app/icon-192.png') ?>" alt="Solid Desert" style="height:72px" class="mb-2">
                <h3 class="box-title mb-3">Client Portal</h3>
                <p class="text-muted">View your loans, schedules and payments</p>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success py-2">
                    <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form class="form-horizontal mt-3 form-material" method="post" action="<?= url('/portal/login') ?>">

                <?= csrf_field() ?>

                <div class="form-group mb-3">
                    <input class="form-control" name="username" type="text" required placeholder="Username" autocomplete="username" autocapitalize="none" autocorrect="off">
                </div>

                <div class="form-group mb-3">
                    <input class="form-control" name="password" type="password" required placeholder="Password" autocomplete="current-password">
                </div>

                <div class="form-group mb-0 text-end">
                    <a href="<?= url('/portal/forgot-password') ?>" class="small">Forgot password?</a>
                </div>

                <div class="form-group mb-3 mt-3">
                    <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars(TurnstileService::siteKey(), ENT_QUOTES, 'UTF-8') ?>"></div>
                </div>

                <div class="form-group text-center mt-4 mb-3">
                    <button class="btn btn-info d-block w-100 waves-effect waves-light" type="submit">
                        Log In
                    </button>
                </div>

                <?php require VIEW_PATH . '/partials/app_install.php'; ?>
                <div data-app-only hidden class="text-center"><a class="small" href="<?= url('/start?choose=1') ?>">&larr; Choose another sign-in</a></div>

                <div class="form-group mb-0 mt-2 text-center">
                    <p class="small text-muted">Don't have portal access? Ask your loan officer to set it up for you.</p>
                </div>

            </form>
        </div>

    </div>
</div>

<script src="<?= asset('assets/libs/jquery/dist/jquery.min.js') ?>"></script>
<script>
$(function(){
    $('.preloader').fadeOut();
});
</script>

</body>
</html>
