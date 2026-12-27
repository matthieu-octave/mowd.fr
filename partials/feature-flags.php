<?php

declare(strict_types=1);

/*
 * Feature flags Datadog (OpenFeature), hors production uniquement.
 * Rien n'est chargé tant que DD_ENV et DD_CLIENT_TOKEN ne sont pas définis dans l'environnement.
 * Les mêmes fichiers partent en préproduction et en production : le domaine public est donc exclu ici.
 */
$ddEnv = (string) getenv('DD_ENV');
$ddClientToken = (string) getenv('DD_CLIENT_TOKEN');
$ddHost = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));

if ($ddEnv === '' || $ddClientToken === '' || in_array($ddHost, ['mowd.fr', 'www.mowd.fr'], true)) {
    return;
}
?>
<script src="https://cdn.jsdelivr.net/npm/@openfeature/web-sdk@1.10.0/dist/global/index.min.js" integrity="sha384-FXd+LhaMt699B8CheyZUpzqXKoOx9OtURgYEzF/mp2Elt0j1eDBaCxnmwlOoXuYC" crossorigin="anonymous" defer></script>
<script src="https://cdn.jsdelivr.net/npm/@datadog/openfeature-browser@2.6.0/bundle/datadog-openfeature-browser.js" integrity="sha384-iKb/J5Nvkq2P7OV9by/rhN/QIDHZJ6rt9r3QDWFFQhoaQZSRQR6nuJmKlWLO5PM8" crossorigin="anonymous" defer></script>
<script src="/js/mowd-flags.js?v=<?= filemtime(__DIR__ . '/../js/mowd-flags.js') ?>" data-env="<?= htmlspecialchars($ddEnv, ENT_QUOTES, 'UTF-8') ?>" data-client-token="<?= htmlspecialchars($ddClientToken, ENT_QUOTES, 'UTF-8') ?>" defer></script>
