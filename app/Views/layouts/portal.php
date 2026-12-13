<?php
use App\Core\PortalAuth;

$portalUser = PortalAuth::user();
$lenderName = trim((string) ((new \App\Models\Company())->primary()['company_name'] ?? '')) ?: 'Client Portal';
?>
<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="robots" content="noindex,nofollow" />
  <title><?= e($title ?? 'My Portal') ?> | <?= e($lenderName) ?></title>
  <?php require VIEW_PATH . '/partials/app_head.php'; ?>

  <link rel="icon" type="image/png" href="<?= asset('assets/images/favicon.png') ?>" />
  <link href="<?= asset('dist/css/style.min.css') ?>" rel="stylesheet" />
  <link href="<?= asset('assets/libs/select2/dist/css/select2.min.css') ?>" rel="stylesheet" />
  <style>
    .portal-sidebar {
      position: fixed; top: 0; left: 0; bottom: 0; width: 240px; z-index: 1030;
      background: #5c5957; overflow-y: auto;
    }
    .portal-sidebar .brand { padding: 20px 16px; color: #fff; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,.08); }
    .portal-sidebar .nav-link { color: rgba(255,255,255,.75); padding: 12px 20px; border-radius: 0; }
    .portal-sidebar .nav-link:hover, .portal-sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.08); }
    .portal-sidebar .nav-link i { width: 22px; display: inline-block; }
    .portal-main { margin-left: 240px; min-height: 100vh; display: flex; flex-direction: column; }
    .portal-topbar { background: #fff; border-bottom: 1px solid #e9ecef; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
    .portal-tabs, .portal-more { display: none; }
    .kpi-icon { width: 42px; height: 42px; min-width: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; }
    @media (max-width: 767px) {
      .portal-main { margin-left: 0; padding-bottom: calc(64px + env(safe-area-inset-bottom)); }
      .portal-topbar { position: sticky; top: 0; z-index: 1020; padding: 10px 16px; padding-top: calc(10px + env(safe-area-inset-top)); }
      .portal-tabs {
        display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: 1040; background: #fff; border-top: 1px solid #e9ecef;
        padding-bottom: env(safe-area-inset-bottom);
      }
      .portal-tabs a, .portal-tabs button {
        flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; min-height: 60px;
        border: 0; background: none; color: #6c757d; font-size: 12px; line-height: 1.2;
      }
      .portal-tabs i { font-size: 22px; line-height: 1; }
      .portal-tabs .active { color: #5c5957; font-weight: 600; }
      .portal-more.show, .portal-more.collapsing {
        display: block; position: fixed; left: 8px; right: 8px; bottom: calc(68px + env(safe-area-inset-bottom)); z-index: 1041;
        background: #fff; border: 1px solid #e9ecef; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,.18); padding: 8px;
      }
      .portal-more a { display: block; padding: 12px; color: #5c5957; }
      /* form fields: 16px stops the iPhone zooming the page when one is tapped */
      .form-control, .form-select, .select2-selection { font-size: 16px !important; }
      /* each table row becomes a card, with the column name beside every value */
      table.stack thead { display: none; }
      table.stack, table.stack tbody, table.stack tr, table.stack td { display: block; width: 100%; }
      table.stack tr { border: 1px solid #e9ecef; border-radius: 10px; margin-bottom: 10px; padding: 6px 0; }
      table.stack td { display: flex; justify-content: space-between; gap: 12px; border: 0 !important; padding: 5px 12px !important; text-align: right !important; }
      table.stack td[data-label]::before { content: attr(data-label); color: #6c757d; text-align: left; }
      table.stack td[colspan] { display: block; text-align: center !important; }
    }
    .preloader {
      display: flex;
      align-items: center;
      justify-content: center;
    }
      [data-app-only][hidden] { display: none !important; }
  </style>
</head>
<body>
<div class="preloader">
  <div class="spinner-border text-info" role="status"></div>
</div>

<div class="d-md-flex">
  <nav class="portal-sidebar d-none d-md-block">
    <div class="brand"><i class="mdi mdi-account-circle"></i> <?= e($lenderName) ?></div>
    <ul class="nav flex-column py-2">
      <?php
        $navItems = [
          ['url' => '/portal/dashboard', 'icon' => 'mdi-view-dashboard', 'label' => 'Dashboard'],
          ['url' => '/portal/loans', 'icon' => 'mdi-cash-multiple', 'label' => 'My Loans'],
          ['url' => '/portal/loan-requests', 'icon' => 'mdi-clipboard-text', 'label' => 'Loan Requests'],
          ['url' => '/portal/payments', 'icon' => 'mdi-credit-card', 'label' => 'My Payments'],
          ['url' => '/portal/letters', 'icon' => 'mdi-email-outline', 'label' => 'Letters'],
          ['url' => '/portal/refund-claims', 'icon' => 'mdi-receipt', 'label' => 'Refund Claims'],
        ];
        $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
      ?>
      <?php foreach ($navItems as $item): ?>
        <li class="nav-item">
          <a class="nav-link <?= str_contains($currentPath, $item['url']) ? 'active' : '' ?>" href="<?= url($item['url']) ?>">
            <i class="mdi <?= $item['icon'] ?>"></i> <?= $item['label'] ?>
          </a>
        </li>
      <?php endforeach; ?>
      <li class="nav-item mt-3 border-top pt-2" style="border-color: rgba(255,255,255,.08) !important;">
        <a class="nav-link" href="<?= url('/portal/logout') ?>"><i class="mdi mdi-logout"></i> Logout</a>
      </li>
    </ul>
  </nav>

  <div class="portal-main w-100">
    <div class="portal-topbar">
      <h5 class="mb-0"><?= e($title ?? 'My Portal') ?></h5>
      <span class="text-muted d-none d-md-inline"><i class="mdi mdi-account"></i> <?= e(($portalUser['first_name'] ?? '') . ' ' . ($portalUser['last_name'] ?? '')) ?></span>
      <span class="text-muted small d-md-none text-truncate ms-2" style="max-width:50%"><?= e($lenderName) ?></span>
    </div>

    <div class="container-fluid py-4 flex-grow-1">
      <?php require $content; ?>
    </div>

    <footer class="footer text-center py-3">
      <?= e($lenderName) ?> &mdash; Client Portal
    </footer>
  </div>
</div>

<?php
  $tabs = [
    ['url' => '/portal/dashboard', 'icon' => 'mdi-view-dashboard', 'label' => 'Home'],
    ['url' => '/portal/loans', 'icon' => 'mdi-cash-multiple', 'label' => 'Loans'],
    ['url' => '/portal/loan-requests', 'icon' => 'mdi-clipboard-text', 'label' => 'Requests'],
    ['url' => '/portal/payments', 'icon' => 'mdi-credit-card', 'label' => 'Payments'],
  ];
?>
<div class="portal-more collapse d-md-none" id="portalMore">
  <a href="<?= url('/portal/letters') ?>"><i class="mdi mdi-email-outline"></i> Letters</a>
  <a href="<?= url('/portal/refund-claims') ?>"><i class="mdi mdi-receipt"></i> Refund Claims</a>
  <a href="<?= url('/portal/logout') ?>"><i class="mdi mdi-logout"></i> Logout</a>
  <a href="<?= url('/start?choose=1') ?>" data-app-only hidden><i class="mdi mdi-account-switch"></i> Choose another sign-in</a>
  <?php require VIEW_PATH . '/partials/app_install.php'; ?>
</div>
<nav class="portal-tabs" aria-label="Portal">
  <?php foreach ($tabs as $tab): ?>
    <a href="<?= url($tab['url']) ?>" class="<?= str_contains($currentPath, $tab['url']) ? 'active' : '' ?>"><i class="mdi <?= $tab['icon'] ?>"></i><?= $tab['label'] ?></a>
  <?php endforeach; ?>
  <button type="button" data-bs-toggle="collapse" data-bs-target="#portalMore" aria-controls="portalMore" aria-expanded="false"
          class="<?= preg_match('#/portal/(letters|refund-claims)#', $currentPath) ? 'active' : '' ?>"><i class="mdi mdi-dots-horizontal"></i>More</button>
</nav>

<script src="<?= asset('assets/libs/jquery/dist/jquery.min.js') ?>"></script>
<script src="<?= asset('assets/libs/select2/dist/js/select2.min.js') ?>"></script>
<script src="<?= asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('dist/js/app-ui.js') ?>"></script>
<script src="<?= asset('dist/js/app-select2-init.js') ?>"></script>
<script>
  $('.preloader').fadeOut();
  // name each cell after its column so a row can be shown as a card on a phone
  $('.portal-main table').has('thead').addClass('stack').each(function () {
    var names = $(this).find('thead th').map(function () { return $.trim($(this).text()); }).get();
    $(this).find('tbody tr').each(function () {
      $(this).children('td:not([colspan])').each(function (i) { if (names[i]) { $(this).attr('data-label', names[i]); } });
    });
  });
</script>
</body>
</html>
