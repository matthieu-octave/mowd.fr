<?php

declare(strict_types=1);

/*
 * Datadog RUM (mesure des performances et des erreurs), chargé après accord dans tarteaucitron.
 * Script généré en PHP pour servir aussi la page statique mentions-legales.html.
 * Il reste vide tant que DD_RUM_CLIENT_TOKEN n'est pas défini dans l'environnement.
 */
header('Content-Type: text/javascript; charset=utf-8');
header('Cache-Control: no-cache');

$clientToken = (string) getenv('DD_RUM_CLIENT_TOKEN');
if ($clientToken === '') {
    exit;
}

// Préproduction et production partagent les mêmes fichiers : le domaine public fait foi.
$host = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
$isProduction = in_array($host, ['mowd.fr', 'www.mowd.fr'], true);
$env = $isProduction ? 'production' : ((string) getenv('DD_ENV') ?: 'preproduction');

$config = json_encode(
    ['clientToken' => $clientToken, 'env' => $env],
    JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP
);
?>
(() => {
  'use strict';
  const { clientToken, env } = <?= $config ?>;
  const tac = window.tarteaucitron;
  if (!tac) return;

  const start = () => {
    window.DD_RUM?.init({
      applicationId: '2aefe22b-9173-4af5-ae04-6d3026df4b1d',
      clientToken,
      site: 'datadoghq.eu',
      service: 'mowd-vitrine',
      env,
      trackingConsent: tac.state.datadogrum === false ? 'not-granted' : 'granted',
      sessionSampleRate: 100,
      // Ni enregistrement d'écran, ni identifiant conservé d'une visite à l'autre.
      sessionReplaySampleRate: 0,
      trackAnonymousUser: false,
      defaultPrivacyLevel: 'mask-user-input',
      trackUserInteractions: true,
      trackResources: true,
      trackLongTasks: true,
    });
  };

  tac.services.datadogrum = {
    key: 'datadogrum',
    type: 'analytic',
    name: 'Datadog RUM',
    uri: 'https://www.datadoghq.com/legal/privacy/',
    readmoreLink: '/mentions-legales.html#article-6',
    needConsent: true,
    cookies: ['_dd_s_v2'],
    js: () => {
      const script = document.createElement('script');
      script.src = 'https://cdn.jsdelivr.net/npm/@datadog/browser-rum-slim@7.22.0/bundle/datadog-rum-slim.js';
      script.integrity = 'sha384-xtVxBVIzoobYfpSJRHIkoyg1JpBK+IiUiwPkywSDNAHg4wJfvul6x6cTZzmXdPM9';
      script.crossOrigin = 'anonymous';
      script.addEventListener('load', start);
      document.head.append(script);
    },
  };

  // Un retrait d'accord arrête la collecte sans attendre la page suivante.
  document.addEventListener('datadogrum_disallowed', () => window.DD_RUM?.setTrackingConsent('not-granted'));
  document.addEventListener('datadogrum_allowed', () => window.DD_RUM?.setTrackingConsent('granted'));

  (tac.job = tac.job || []).push('datadogrum');
})();
