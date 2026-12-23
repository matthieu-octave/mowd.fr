<?php

declare(strict_types=1);

$pageTitle = 'MOWD — Agence digitale à Gandrange';
$pageDescription = 'MOWD conçoit des sites web, outils numériques et parcours digitaux adaptés aux besoins réels des indépendants et entreprises.';
$canonicalUrl = 'https://mowd.fr/';

require __DIR__ . '/partials/markdown-negotiation.php';
require __DIR__ . '/partials/contact-handler.php';
require __DIR__ . '/partials/site-header.php';
require __DIR__ . '/partials/navigation.php';
?>
<main id="contenu">
    <?php require __DIR__ . '/partials/sections/hero.php'; ?>
    <?php require __DIR__ . '/partials/sections/agency.php'; ?>
    <?php require __DIR__ . '/partials/sections/expertises.php'; ?>
    <?php require __DIR__ . '/partials/sections/services.php'; ?>
    <?php require __DIR__ . '/partials/sections/method.php'; ?>
    <?php require __DIR__ . '/partials/sections/indeform.php'; ?>
    <?php require __DIR__ . '/partials/sections/contact.php'; ?>
</main>
<?php require __DIR__ . '/partials/site-footer.php'; ?>
