<?php

declare(strict_types=1);

/**
 * Négociation de contenu : sert une version Markdown des pages aux agents qui
 * envoient « Accept: text/markdown ». Le HTML reste la réponse par défaut.
 *
 * Le Markdown est produit à partir du HTML de la page : aucun texte n'est à
 * maintenir en double. L'attribut data-markdown="ignore" exclut un bloc décoratif.
 */

/** Vrai si le client demande explicitement text/markdown, sans lui préférer le HTML. */
function mowdPrefersMarkdown(string $accept): bool
{
    $quality = [];
    foreach (explode(',', strtolower($accept)) as $range) {
        $parts = array_map('trim', explode(';', $range));
        $type = array_shift($parts);
        $q = 1.0;
        foreach ($parts as $part) {
            if (preg_match('/^q\s*=\s*([0-9.]+)$/', $part, $match)) {
                $q = (float) $match[1];
            }
        }
        $quality[$type] = max($quality[$type] ?? 0.0, $q);
    }
    $markdown = $quality['text/markdown'] ?? 0.0;

    // Le type le plus précis l'emporte : text/html, puis text/*, puis */*.
    $html = $quality['text/html'] ?? $quality['text/*'] ?? $quality['*/*'] ?? 0.0;

    return $markdown > 0 && $markdown >= $html;
}

/** Transforme une adresse relative en adresse absolue, à partir de l'URL canonique. */
function mowdAbsoluteUrl(string $url, string $base): string
{
    if ($url === '' || preg_match('/^[a-z][a-z0-9+.-]*:/i', $url)) {
        return $url;
    }
    if ($url[0] === '#') {
        return $base . $url;
    }
    preg_match('~^(https?://[^/]+)(/.*)?$~', $base, $match);
    $origin = $match[1] ?? '';
    if ($url[0] === '/') {
        return $origin . $url;
    }
    $directory = preg_replace('~[^/]*$~', '', $match[2] ?? '/');

    return $origin . $directory . preg_replace('~^\./~', '', $url);
}

function mowdMarkdownIgnored(DOMNode $node): bool
{
    if (!$node instanceof DOMElement) {
        return !$node instanceof DOMText;
    }

    return in_array($node->nodeName, ['script', 'style', 'noscript', 'template', 'form', 'nav', 'button', 'svg', 'img', 'i'], true)
        || $node->getAttribute('aria-hidden') === 'true'
        || $node->getAttribute('data-markdown') === 'ignore';
}

/** Contenu en ligne : texte, liens, gras, italique. */
function mowdMarkdownInline(DOMNode $parent, string $base): string
{
    $output = '';
    $previousIsElement = false;
    foreach ($parent->childNodes as $node) {
        if (mowdMarkdownIgnored($node)) {
            continue;
        }
        if ($node instanceof DOMText) {
            $text = preg_replace('/[ \t\r\n]+/', ' ', $node->nodeValue);
            $output .= preg_replace('/([\\\\`*_\[\]<>])/', '\\\\$1', $text);
            $previousIsElement = false;
            continue;
        }
        if ($node->nodeName === 'br') {
            $output = rtrim($output) . "\\\n";
            $previousIsElement = false;
            continue;
        }
        $inner = mowdMarkdownInline($node, $base);
        $text = trim($inner);
        if ($text === '') {
            continue;
        }
        if ($node->nodeName === 'a' && $node->getAttribute('href') !== '') {
            $url = strtr(mowdAbsoluteUrl($node->getAttribute('href'), $base), [' ' => '%20', '(' => '%28', ')' => '%29']);
            $text = '[' . $text . '](' . $url . ')';
        } elseif (in_array($node->nodeName, ['strong', 'b'], true)) {
            $text = '**' . $text . '**';
        } elseif ($node->nodeName === 'em') {
            $text = '*' . $text . '*';
        }
        // Le CSS sépare visuellement deux éléments accolés : une espace joue ce rôle ici.
        $before = $previousIsElement || preg_match('/^\s/', $inner) ? ' ' : '';
        $output .= $before . $text . (preg_match('/\s$/', $inner) ? ' ' : '');
        $previousIsElement = true;
    }

    return preg_replace(['/ {2,}/', '/\n +/'], [' ', "\n"], $output);
}

/** @return list<string> Blocs Markdown, à séparer par une ligne vide. */
function mowdMarkdownBlocks(DOMNode $parent, string $base): array
{
    $containers = ['main', 'section', 'article', 'div', 'header', 'footer', 'aside', 'dl', 'address'];
    $blocks = [];
    $inline = $parent->ownerDocument->createElement('span');
    $flush = static function () use (&$inline, &$blocks, $base): void {
        $text = trim(mowdMarkdownInline($inline, $base));
        if ($text !== '') {
            $blocks[] = $text;
        }
        $inline = $inline->ownerDocument->createElement('span');
    };

    foreach ($parent->childNodes as $node) {
        if (mowdMarkdownIgnored($node)) {
            continue;
        }
        $name = $node->nodeName;
        if (preg_match('/^h([1-6])$/', $name, $match)) {
            $flush();
            $title = trim(str_replace("\\\n", ' ', mowdMarkdownInline($node, $base)));
            $blocks[] = str_repeat('#', (int) $match[1]) . ' ' . $title;
        } elseif ($name === 'ul' || $name === 'ol') {
            $flush();
            $items = [];
            $loose = false;
            foreach ($node->childNodes as $item) {
                if ($item->nodeName !== 'li' || mowdMarkdownIgnored($item)) {
                    continue;
                }
                $content = mowdMarkdownBlocks($item, $base);
                if ($content === []) {
                    continue;
                }
                $loose = $loose || count($content) > 1;
                $marker = $name === 'ol' ? (count($items) + 1) . '. ' : '- ';
                $indent = "\n" . str_repeat(' ', strlen($marker));
                $items[] = $marker . preg_replace('/\n(?=[^\n])/', $indent, implode("\n\n", $content));
            }
            if ($items !== []) {
                $blocks[] = implode($loose ? "\n\n" : "\n", $items);
            }
        } elseif ($name === 'dt') {
            $flush();
            $blocks[] = '**' . trim(mowdMarkdownInline($node, $base)) . '**';
        } elseif ($name === 'p' || $name === 'dd') {
            $flush();
            $text = trim(mowdMarkdownInline($node, $base));
            if ($text !== '') {
                $blocks[] = $text;
            }
        } elseif (in_array($name, $containers, true)) {
            $flush();
            array_push($blocks, ...mowdMarkdownBlocks($node, $base));
        } else {
            $inline->appendChild($node->cloneNode(true));
        }
    }
    $flush();

    return $blocks;
}

/** Convertit une page complète ; renvoie null si elle n'est pas exploitable. */
function mowdHtmlToMarkdown(string $html): ?string
{
    $previous = libxml_use_internal_errors(true);
    $document = new DOMDocument();
    $loaded = $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    $main = $loaded ? $document->getElementsByTagName('main')->item(0) : null;
    if ($main === null) {
        return null;
    }

    $xpath = new DOMXPath($document);
    $meta = [
        'title' => trim($xpath->evaluate('string(//head/title)')),
        'description' => trim($xpath->evaluate('string(//meta[@name="description"]/@content)')),
        'url' => trim($xpath->evaluate('string(//link[@rel="canonical"]/@href)')),
        'lang' => $xpath->evaluate('string(/html/@lang)'),
    ];
    $blocks = mowdMarkdownBlocks($main, $meta['url']);
    if ($blocks === []) {
        return null;
    }

    $frontMatter = "---\n";
    foreach (array_filter($meta) as $key => $value) {
        $frontMatter .= $key . ': ' . json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    }

    return $frontMatter . "---\n\n" . implode("\n\n", $blocks) . "\n";
}

// Annoncé sur les deux variantes, pour que les caches ne les confondent pas.
header('Vary: Accept', false);

if (in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
    && extension_loaded('dom')
    && mowdPrefersMarkdown($_SERVER['HTTP_ACCEPT'] ?? '')) {
    ob_start(static function (string $html): string {
        $markdown = http_response_code() === 200 ? mowdHtmlToMarkdown($html) : null;
        if ($markdown === null) {
            return $html;
        }
        header('Content-Type: text/markdown; charset=utf-8');
        // Cloudflare ne distingue pas les variantes selon Accept : ne jamais y stocker le Markdown.
        header('Cache-Control: private, no-store');
        header_remove('Set-Cookie');

        return $markdown;
    });
}
