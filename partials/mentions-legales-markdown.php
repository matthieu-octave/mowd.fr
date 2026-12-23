<?php

declare(strict_types=1);

// Page statique : .htaccess dirige ici les seules requêtes « Accept: text/markdown ».
require __DIR__ . '/markdown-negotiation.php';
readfile(__DIR__ . '/../mentions-legales.html');
