<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="author" content="Matthieu Octave — MOWD">
    <meta name="theme-color" content="#171a17">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="icon" type="image/svg+xml" href="/img/brand-proposals/mowd-mark-graphiste.svg">
    <link rel="alternate icon" type="image/png" href="/img/favicon.png">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="https://mowd.fr/img/mowd-partage.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="MOWD — Agence web et produits numériques">
    <meta name="twitter:card" content="summary_large_image">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="preload" href="/css/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/css/fonts.css">
    <link rel="stylesheet" href="/css/mowd.css?v=<?= filemtime(__DIR__ . '/../css/mowd.css') ?>">
    <link rel="stylesheet" href="/css/mowd-brand.css?v=<?= filemtime(__DIR__ . '/../css/mowd-brand.css') ?>">
    <link rel="stylesheet" href="/css/mowd-cookies.css?v=<?= filemtime(__DIR__ . '/../css/mowd-cookies.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/tarteaucitronjs@1.37.0/tarteaucitron.min.js"></script>
    <script>
        // softConsentMode : Tag Manager (Analytics, Ads, Facebook, LinkedIn, Snapchat, Trustpilot) n'est chargé qu'après accord.
        window.tarteaucitronCustomText = {alertBigPrivacy: 'Avec votre accord, ce site utilise des cookies de mesure d’audience, de performance et de publicité (Google, Datadog, Facebook, LinkedIn, Snapchat) et affiche les avis Trustpilot.'};
        tarteaucitron.init({softConsentMode:true,privacyUrl:'/mentions-legales.html',hashtag:'#tarteaucitron',cookieName:'tarteaucitron',orientation:'middle',groupServices:false,showAlertSmall:false,cookieslist:false,closePopup:false,showIcon:true,iconPosition:'BottomLeft',adblocker:false,DenyAllCta:true,AcceptAllCta:true,highPrivacy:true,handleBrowserDNTRequest:false,removeCredit:true,moreInfoLink:true,useExternalCss:false,useExternalJs:false,mandatory:true});
    </script>
    <script src="https://www.google.com/recaptcha/api.js?hl=fr" async defer></script>
    <script type="application/ld+json">
    {"@context":"https://schema.org","@type":"ProfessionalService","name":"MOWD","alternateName":"MO Web Dev","url":"https://mowd.fr/","logo":"https://mowd.fr/img/brand-proposals/mowd-logo-graphiste-signature.svg","image":"https://mowd.fr/img/mowd-partage.png","description":"Conception de sites web, outils numériques et accompagnement digital.","address":{"@type":"PostalAddress","streetAddress":"19 place Jeanne d'Arc","addressLocality":"Gandrange","postalCode":"57175","addressCountry":"FR"},"telephone":"+33632210290","openingHours":"Mo-Sa 09:00-19:00"}
    </script>
</head>
<body id="haut">
    <a class="skip-link" href="#contenu">Aller au contenu</a>
