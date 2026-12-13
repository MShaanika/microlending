<?php /* In the <head> of the app's pages (staff, client and applicant): what a phone needs to install and run it as an app. */ ?>
<link rel="manifest" href="<?= asset('portal.webmanifest') ?>">
<meta name="theme-color" content="#5c5957">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Solid Desert">
<link rel="apple-touch-icon" href="<?= asset('assets/images/app/apple-touch-icon.png') ?>">
<script>
(function () {
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register(<?= json_encode(url('/sw.js'), JSON_HEX_TAG) ?>).catch(function () {});
  }
  var standalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
  var apple = /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  var prompt = null;

  // every [data-install] block appears only when this phone can still install the app
  function show() {
    document.querySelectorAll('[data-install]').forEach(function (block) {
      block.hidden = standalone || (!prompt && !apple);
      var button = block.querySelector('[data-install-button]');
      var hint = block.querySelector('[data-install-apple]');
      if (button) { button.hidden = !prompt; }
      if (hint) { hint.hidden = !!prompt || !apple; }
    });
  }
  // only take over Chrome's own install offer on pages that have our button to show instead
  window.addEventListener('beforeinstallprompt', function (e) { if (!document.querySelector('[data-install]')) { return; } e.preventDefault(); prompt = e; show(); });
  window.addEventListener('appinstalled', function () { prompt = null; standalone = true; show(); });

  document.addEventListener('DOMContentLoaded', function () {
    show();
    // links such as "choose another sign-in" that only make sense inside the installed app
    document.querySelectorAll('[data-app-only]').forEach(function (el) { el.hidden = !standalone; });
  });
  // captured on the document so that rows added later (tables that load themselves) are covered too
  document.addEventListener('click', function (e) {
    if (prompt && e.target.closest('[data-install-button]')) { prompt.prompt(); prompt = null; show(); return; }
    // inside the installed app on an iPhone a new window has no sign-in and no way back: stay in this one
    var a = standalone && apple ? e.target.closest('a[target="_blank"]') : null;
    if (a && a.origin === location.origin) {
      a.removeAttribute('target');
      if (/\/download$/.test(a.pathname)) { a.setAttribute('download', ''); }
    }
  }, true);
})();
</script>
