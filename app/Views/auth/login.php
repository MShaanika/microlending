<?php
use App\Core\Session;
use App\Models\Company;
use App\Services\TurnstileService;

$error = class_exists(Session::class) ? Session::flash('error') : null;
$success = class_exists(Session::class) ? Session::flash('success') : null;
$company = (new Company())->primary() ?: [];
$brandName = $company['brand_name'] ?: ($company['company_name'] ?? '') ?: 'Micro Lending System';
$faviconUrl = !empty($company['favicon']) ? asset($company['favicon']) : (!empty($company['logo']) ? asset($company['logo']) : asset('assets/images/logo-icon.png'));
$loginLogoUrl = !empty($company['logo']) ? asset($company['logo']) : asset('assets/images/logo-icon.png');
$primaryColor = $company['primary_color'] ?? '#25a9e0';
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <title>Login | <?= htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="<?= $faviconUrl ?>">
    <link href="<?= asset('dist/css/style.min.css') ?>" rel="stylesheet">
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <?php require ROOT_PATH . '/app/Views/partials/app_head.php'; ?>
    <style>
        .btn-info { background-color: <?= htmlspecialchars($primaryColor, ENT_QUOTES, 'UTF-8') ?> !important; border-color: <?= htmlspecialchars($primaryColor, ENT_QUOTES, 'UTF-8') ?> !important; }
        .btn-info:hover { filter: brightness(90%); }
        .auth-box a.link { color: <?= htmlspecialchars($primaryColor, ENT_QUOTES, 'UTF-8') ?> !important; }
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

            <div id="loginform">

                <div class="logo text-center">
                    <?php if (!empty($company['logo'])): ?>
                        <div class="d-inline-block rounded p-3 mb-2" style="background-color: <?= htmlspecialchars($primaryColor, ENT_QUOTES, 'UTF-8') ?>;">
                            <img src="<?= $loginLogoUrl ?>" alt="logo" style="max-height: 180px; max-width: 240px; object-fit: contain;">
                        </div>
                    <?php else: ?>
                        <img src="<?= $loginLogoUrl ?>" alt="logo" style="max-height: 204px; max-width: 260px; object-fit: contain;" class="mb-2">
                    <?php endif; ?>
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

                <form class="form-horizontal mt-3 form-material" method="post" action="<?= url('/login') ?>">

                    <?= csrf_field() ?>

                    <div class="form-group mb-3">
                        <input class="form-control" name="login" type="text" required placeholder="Username or Email" autocomplete="username" autocapitalize="none">
                    </div>

                    <div class="form-group mb-4">
                        <div class="input-group">
                            <input class="form-control" name="password" id="loginPassword" type="password" required placeholder="Password" autocomplete="current-password">
                            <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword" tabindex="-1" aria-label="Show/hide password">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars(TurnstileService::siteKey(), ENT_QUOTES, 'UTF-8') ?>"></div>
                    </div>

                    <div class="form-group">
                        <div class="d-flex">
                            <div class="ms-auto">
                                <a href="<?= url('/forgot-password') ?>" class="link font-weight-medium">
                                    <i class="fa fa-lock me-1"></i> Forgot pwd?
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="form-group text-center mt-4 mb-3">
                        <button class="btn btn-info d-block w-100 waves-effect waves-light" type="submit">
                            Log In
                        </button>
                    </div>

                </form>
                <?php require ROOT_PATH . '/app/Views/partials/app_install.php'; ?>
                <div data-app-only hidden class="text-center"><a class="small" href="<?= url('/start?choose=1') ?>">&larr; Choose another sign-in</a></div>
            </div>

        </div>

    </div>
</div>

<script src="<?= asset('assets/libs/jquery/dist/jquery.min.js') ?>"></script>
<script src="<?= asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('dist/js/password-tools.js') ?>"></script>

<script>
$(function(){
    $('.preloader').fadeOut();
});
document.addEventListener('DOMContentLoaded', function () {
  var input = document.getElementById('loginPassword');
  var toggleBtn = document.getElementById('toggleLoginPassword');
  var icon = toggleBtn ? toggleBtn.querySelector('i') : null;
  window.PasswordTools.bindToggle(toggleBtn, [input], icon, { masked: 'fa-eye', visible: 'fa-eye-slash' });
});
</script>

</body>
</html>