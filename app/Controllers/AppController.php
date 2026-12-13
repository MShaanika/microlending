<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\PortalAuth;

/** The phone app (staff and clients): where it opens, and the pieces of it that cannot be plain files. */
class AppController extends Controller
{
    /**
     * Where the app opens: straight to the dashboard of whoever is signed in, otherwise a choice of sign-in.
     * /start?choose=1 always shows the choice (someone who is both staff and a client, or wants the other account).
     */
    public function start(): void
    {
        if (empty($_GET['choose'])) {
            if (Auth::check()) {
                $this->redirect(Auth::homePath());
            }
            if (PortalAuth::check()) {
                $this->redirect('/portal/dashboard');
            }
        }
        require ROOT_PATH . '/app/Views/app/start.php';
    }

    /**
     * The service worker, served from /sw.js so that it controls the whole app (a worker controls the folder it is served from).
     * It keeps NO page or file on the phone: they hold money and personal details, and phones get shared. All it does is show
     * a short "you are offline" page when there is no connection.
     */
    public function serviceWorker(): void
    {
        header('Content-Type: application/javascript; charset=utf-8');
        header('Cache-Control: no-cache');
        echo <<<'JS'
'use strict';
var OFFLINE = '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
  + '<title>Offline</title></head><body style="font-family:system-ui,sans-serif;text-align:center;padding:48px 24px;color:#5c5957">'
  + '<h1 style="font-size:1.4rem">You are offline</h1><p>Check your internet connection, then try again.</p>'
  + '<button onclick="location.reload()" style="font:inherit;padding:12px 28px;border:0;border-radius:8px;background:#5c5957;color:#fff">Try again</button></body></html>';

self.addEventListener('install', function () { self.skipWaiting(); });
self.addEventListener('activate', function (event) { event.waitUntil(self.clients.claim()); });
self.addEventListener('fetch', function (event) {
  if (event.request.mode !== 'navigate') { return; }
  event.respondWith(fetch(event.request).catch(function () {
    return new Response(OFFLINE, { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } });
  }));
});
JS;
    }
}
