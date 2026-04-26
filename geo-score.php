<?php
/**
 * GEO Score — Open Source standalone auditor
 *
 * CLI:     php geo-score.php https://example.com [--lang=en|fr] [--json]
 * Library: require 'geo-score.php'; $result = geoScore('https://example.com', 'en');
 *
 * No database, no session, no rate limiting, no honeypot.
 * 32 criteria across 7 families, 76 points total, normalized to /100.
 *
 * @license MIT
 */

declare(strict_types=1);

// ═════════════════════════════════════════════════════════════════════════════
// PUBLIC API
// ═════════════════════════════════════════════════════════════════════════════

/**
 * Run a full GEO Score audit on a URL.
 *
 * @param string $url  The URL to audit (must be http or https)
 * @param string $lang 'en' or 'fr' — controls tip language
 * @return array {url, domain, score, max, duration_ms, families, checks}
 * @throws InvalidArgumentException on invalid URL
 * @throws RuntimeException if the site is unreachable
 */
function geoScore(string $url, string $lang = 'en'): array {
    $lang = $lang === 'fr' ? 'fr' : 'en';

    // ── Validate URL ─────────────────────────────────────────────────────────
    $url = trim($url);
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
        throw new InvalidArgumentException('Invalid URL: ' . $url);
    }

    $scheme = parse_url($url, PHP_URL_SCHEME);
    if (!in_array($scheme, ['http', 'https'], true)) {
        throw new InvalidArgumentException('Only http and https URLs are supported.');
    }

    $host = parse_url($url, PHP_URL_HOST);
    if (!$host) {
        throw new InvalidArgumentException('Cannot parse host from URL.');
    }

    // Anti-SSRF: block private/reserved IPs
    $resolvedIp = gethostbyname($host);
    if ($resolvedIp === $host || filter_var($resolvedIp, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
        throw new InvalidArgumentException('This URL cannot be analyzed (private/reserved IP).');
    }

    $domain  = strtolower($host);
    $rootUrl = $scheme . '://' . $host;

    // ── Load tips ────────────────────────────────────────────────────────────
    $TIPS = require __DIR__ . '/tips.php';

    // ── Fetch phase ──────────────────────────────────────────────────────────
    $startTime = microtime(true);

    $robotsTxt = fetchBody($rootUrl . '/robots.txt');
    $llmsTxt   = fetchBody($rootUrl . '/llms.txt');
    $pageData  = fetchPage($url);

    if ($pageData === null) {
        $durationMs = (int)((microtime(true) - $startTime) * 1000);
        throw new RuntimeException('The site is unreachable. Please check the URL and try again.');
    }

    $html         = $pageData['body'];
    $headers      = $pageData['headers'];
    $timing       = $pageData['timing'];
    $protocol     = $pageData['protocol'];
    $effectiveUrl = $pageData['effective_url'];

    // Truncate HTML to 2MB to prevent OOM
    if (strlen($html) > 2 * 1024 * 1024) {
        $html = substr($html, 0, 2 * 1024 * 1024);
    }

    // Parse DOM
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);

    // Extract JSON-LD blocks once (used by multiple checkers)
    $jsonLdBlocks = extractJsonLd($dom);

    // ── Run 7 checkers ───────────────────────────────────────────────────────
    $checks = array_merge(
        checkCrawlability($robotsTxt, $llmsTxt),
        checkBotAccess($robotsTxt, $headers),
        checkInfrastructure($headers, $timing, $effectiveUrl, $protocol),
        checkHtmlStructure($dom),
        checkJsonLd($jsonLdBlocks, $dom),
        checkSemantic($dom, $jsonLdBlocks),
    );

    // ── Score computation ────────────────────────────────────────────────────
    $scoreRaw = array_sum(array_column($checks, 'score'));
    $scoreMax = 76;
    $scoreFinal = (int)round($scoreRaw / $scoreMax * 100);
    $scoreFinal = max(0, min(100, $scoreFinal));

    // ── Inject tips ──────────────────────────────────────────────────────────
    foreach ($checks as &$check) {
        $tip = $TIPS[$check['key']] ?? null;
        if ($tip) {
            $check['name']   = $tip['name'][$lang] ?? $check['key'];
            $check['tip']    = $tip[$check['passed'] ? 'pass' : 'fail'][$lang] ?? '';
            $check['family'] = $tip['family'] ?? '';
        }
    }
    unset($check);

    $durationMs = (int)((microtime(true) - $startTime) * 1000);

    return [
        'url'         => $url,
        'domain'      => $domain,
        'score'       => $scoreFinal,
        'max'         => 100,
        'duration_ms' => $durationMs,
        'families'    => buildFamilies($checks),
        'checks'      => $checks,
    ];
}


// ═════════════════════════════════════════════════════════════════════════════
// HELPER FUNCTIONS
// ═════════════════════════════════════════════════════════════════════════════

/**
 * Fetch a URL body. Returns string or null on failure.
 */
function fetchBody(string $url): ?string {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_USERAGENT      => 'GEOScore/1.0 (+https://github.com/kairos-platform/geo-score)',
        CURLOPT_ENCODING       => '',
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($body !== false && $code >= 200 && $code < 400) ? $body : null;
}

/**
 * Fetch a page with full metadata (headers, timing, protocol).
 */
function fetchPage(string $url): ?array {
    $responseHeaders = [];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_USERAGENT      => 'GEOScore/1.0 (+https://github.com/kairos-platform/geo-score)',
        CURLOPT_ENCODING       => '',
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_2_0,
        CURLOPT_HEADERFUNCTION => function ($ch, $header) use (&$responseHeaders) {
            $parts = explode(':', $header, 2);
            if (count($parts) === 2) {
                $responseHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
            }
            return strlen($header);
        },
    ]);

    $body = curl_exec($ch);
    if ($body === false || curl_errno($ch)) {
        curl_close($ch);
        return null;
    }

    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($code < 200 || $code >= 400) {
        curl_close($ch);
        return null;
    }

    $result = [
        'body'          => $body,
        'headers'       => $responseHeaders,
        'http_code'     => $code,
        'timing'        => [
            'starttransfer' => curl_getinfo($ch, CURLINFO_STARTTRANSFER_TIME),
            'total'         => curl_getinfo($ch, CURLINFO_TOTAL_TIME),
        ],
        'protocol'      => curl_getinfo($ch, CURLINFO_HTTP_VERSION),
        'effective_url' => curl_getinfo($ch, CURLINFO_EFFECTIVE_URL),
    ];
    curl_close($ch);
    return $result;
}

/**
 * Extract all JSON-LD blocks from a DOMDocument.
 */
function extractJsonLd(DOMDocument $dom): array {
    $blocks = [];
    $scripts = $dom->getElementsByTagName('script');
    foreach ($scripts as $script) {
        if ($script->getAttribute('type') === 'application/ld+json') {
            $data = json_decode($script->textContent, true);
            if (json_last_error() === JSON_ERROR_NONE && $data !== null) {
                $blocks[] = $data;
            }
        }
    }
    return $blocks;
}

/**
 * Recursively search for a property in JSON-LD data.
 */
function jsonLdHasProperty($data, string $property): bool {
    if (is_array($data)) {
        if (array_key_exists($property, $data)) {
            return true;
        }
        foreach ($data as $value) {
            if (is_array($value) && jsonLdHasProperty($value, $property)) {
                return true;
            }
        }
    }
    return false;
}

/**
 * Recursively search for a string value in JSON-LD data.
 */
function jsonLdContainsValue($data, string $needle): bool {
    if (is_string($data)) {
        return stripos($data, $needle) !== false;
    }
    if (is_array($data)) {
        foreach ($data as $value) {
            if (jsonLdContainsValue($value, $needle)) {
                return true;
            }
        }
    }
    return false;
}

/**
 * Recursively search for a @type value in JSON-LD data.
 */
function jsonLdHasType($data, string $type): bool {
    if (is_array($data)) {
        if (isset($data['@type'])) {
            $types = is_array($data['@type']) ? $data['@type'] : [$data['@type']];
            if (in_array($type, $types, true)) {
                return true;
            }
        }
        foreach ($data as $value) {
            if (is_array($value) && jsonLdHasType($value, $type)) {
                return true;
            }
        }
    }
    return false;
}

/**
 * Find a specific value in JSON-LD data (first match).
 */
function findJsonLdValue($data, string $property): ?string {
    if (is_array($data)) {
        if (isset($data[$property]) && is_string($data[$property])) {
            return $data[$property];
        }
        foreach ($data as $value) {
            if (is_array($value)) {
                $found = findJsonLdValue($value, $property);
                if ($found !== null) return $found;
            }
        }
    }
    return null;
}

/**
 * Build aggregated family scores.
 */
function buildFamilies(array $checks): array {
    $map = [];
    $labels = [
        'crawlability' => ['en' => 'Crawlability', 'fr' => 'Crawlabilité'],
        'bots'         => ['en' => 'Bot Access', 'fr' => 'Accès des bots'],
        'infra'        => ['en' => 'Infrastructure', 'fr' => 'Infrastructure'],
        'html'         => ['en' => 'HTML Structure', 'fr' => 'Structure HTML'],
        'jsonld'       => ['en' => 'JSON-LD', 'fr' => 'JSON-LD'],
        'semantic'     => ['en' => 'Semantic', 'fr' => 'Sémantique'],
        'geo'          => ['en' => 'GEO Signals', 'fr' => 'Signaux GEO'],
    ];

    foreach ($checks as $c) {
        $f = $c['family'] ?? 'other';
        if (!isset($map[$f])) {
            $map[$f] = ['key' => $f, 'score' => 0, 'max' => 0];
        }
        $map[$f]['score'] += $c['score'];
        $map[$f]['max']   += $c['max'];
    }

    $result = [];
    foreach ($labels as $key => $label) {
        if (isset($map[$key])) {
            $result[] = [
                'key'   => $key,
                'label' => $label,
                'score' => $map[$key]['score'],
                'max'   => $map[$key]['max'],
            ];
        }
    }
    return $result;
}


// ═════════════════════════════════════════════════════════════════════════════
// CHECKERS
// ═════════════════════════════════════════════════════════════════════════════

function makeCheck(string $key, bool $passed, int $max): array {
    return ['key' => $key, 'passed' => $passed, 'score' => $passed ? $max : 0, 'max' => $max];
}

// ─── Crawlability (CR1-CR3, G1, G2) ─────────────────────────────────────────

function checkCrawlability(?string $robotsTxt, ?string $llmsTxt): array {
    return [
        makeCheck('CR1', $robotsTxt !== null, 2),
        makeCheck('CR2', $robotsTxt !== null && stripos($robotsTxt, 'sitemap:') !== false, 2),
        makeCheck('CR3', $llmsTxt !== null && str_starts_with(trim($llmsTxt), '#'), 3),
        makeCheck('G1', $llmsTxt !== null && strpos($llmsTxt, '##') !== false, 1),
        makeCheck('G2', $robotsTxt !== null && (stripos($robotsTxt, 'llms.txt') !== false || stripos($robotsTxt, 'sitemap-llm') !== false), 1),
    ];
}

// ─── Bot Access (CR4-CR9) ────────────────────────────────────────────────────

function checkBotAccess(?string $robotsTxt, array $headers): array {
    $bots = [
        'CR4' => ['GPTBot', 4],
        'CR5' => ['ClaudeBot', 4],
        'CR6' => ['PerplexityBot', 4],
        'CR7' => ['CCBot', 2],
        'CR8' => ['Google-Extended', 2],
    ];

    $rules = parseRobotsTxt($robotsTxt ?? '');
    $checks = [];

    foreach ($bots as $key => [$botName, $points]) {
        $allowed = isBotAllowed($rules, $botName);
        $checks[] = makeCheck($key, $allowed, $points);
    }

    // CR9: X-Robots-Tag
    $xRobots = $headers['x-robots-tag'] ?? '';
    $hasNoAi = stripos($xRobots, 'noai') !== false || stripos($xRobots, 'noimageai') !== false;
    $checks[] = makeCheck('CR9', !$hasNoAi, 2);

    return $checks;
}

/**
 * Parse robots.txt into per-agent rules.
 * Returns: ['*' => ['allow' => [...], 'disallow' => [...]], 'gptbot' => [...], ...]
 */
function parseRobotsTxt(string $content): array {
    $rules = [];
    $currentAgents = [];

    foreach (explode("\n", $content) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;

        if (preg_match('/^user-agent:\s*(.+)$/i', $line, $m)) {
            $agent = strtolower(trim($m[1]));
            $currentAgents[] = $agent;
            if (!isset($rules[$agent])) {
                $rules[$agent] = ['allow' => [], 'disallow' => []];
            }
        } elseif (preg_match('/^(allow|disallow):\s*(.*)$/i', $line, $m)) {
            $type = strtolower($m[1]);
            $path = trim($m[2]);
            foreach ($currentAgents as $agent) {
                $rules[$agent][$type][] = $path;
            }
        } else {
            // Non-directive line resets current agents
            $currentAgents = [];
        }
    }
    return $rules;
}

/**
 * Check if a bot is allowed to crawl / (root).
 */
function isBotAllowed(array $rules, string $botName): bool {
    $agent = strtolower($botName);

    // Check specific rules for this bot
    if (isset($rules[$agent])) {
        $r = $rules[$agent];
        // Explicit Allow: / takes precedence if present
        if (in_array('/', $r['allow'], true)) return true;
        // Disallow: / blocks the bot
        if (in_array('/', $r['disallow'], true)) return false;
        // Empty disallow or other paths = allowed
        return true;
    }

    // Fall back to wildcard
    if (isset($rules['*'])) {
        $r = $rules['*'];
        if (in_array('/', $r['allow'], true)) return true;
        if (in_array('/', $r['disallow'], true)) return false;
    }

    // No rules = allowed
    return true;
}

// ─── Infrastructure (A1-A5) ──────────────────────────────────────────────────

function checkInfrastructure(array $headers, array $timing, string $effectiveUrl, int $protocol): array {
    $encoding = $headers['content-encoding'] ?? '';

    return [
        makeCheck('A1', $timing['starttransfer'] < 0.6, 3),
        makeCheck('A2', stripos($encoding, 'gzip') !== false || stripos($encoding, 'br') !== false, 2),
        makeCheck('A3', parse_url($effectiveUrl, PHP_URL_SCHEME) === 'https', 2),
        makeCheck('A4', $protocol >= 2, 2), // CURL_HTTP_VERSION_2_0 = 2
        makeCheck('A5', isset($headers['strict-transport-security']) || isset($headers['content-security-policy']), 1),
    ];
}

// ─── HTML Structure (C1-C6) ──────────────────────────────────────────────────

function checkHtmlStructure(DOMDocument $dom): array {
    // C1: Single H1
    $h1Count = $dom->getElementsByTagName('h1')->length;

    // C2: Heading hierarchy (no skips)
    $headings = [];
    foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $tag) {
        if ($dom->getElementsByTagName($tag)->length > 0) {
            $headings[] = (int)substr($tag, 1);
        }
    }
    sort($headings);
    $hierarchyOk = true;
    for ($i = 1; $i < count($headings); $i++) {
        if ($headings[$i] - $headings[$i - 1] > 1) {
            $hierarchyOk = false;
            break;
        }
    }

    // C3: Semantic HTML5 (<main> or <article>)
    $hasMain = $dom->getElementsByTagName('main')->length > 0;
    $hasArticle = $dom->getElementsByTagName('article')->length > 0;

    // C4: Image alt text >= 90%
    $images = $dom->getElementsByTagName('img');
    $imgTotal = $images->length;
    $imgWithAlt = 0;
    foreach ($images as $img) {
        if ($img->getAttribute('alt') !== '') $imgWithAlt++;
    }
    $altOk = $imgTotal === 0 || ($imgTotal > 0 && $imgWithAlt / $imgTotal >= 0.9);

    // C5: Descriptive links (no generic "click here", "read more", etc.)
    $links = $dom->getElementsByTagName('a');
    $genericPatterns = ['click here', 'read more', 'learn more', 'here', 'cliquez ici', 'en savoir plus', 'lire la suite', 'ici'];
    $hasGeneric = false;
    foreach ($links as $link) {
        $text = strtolower(trim($link->textContent));
        if (in_array($text, $genericPatterns, true)) {
            $hasGeneric = true;
            break;
        }
    }

    // C6: Structured lists
    $hasLists = $dom->getElementsByTagName('ul')->length > 0
             || $dom->getElementsByTagName('ol')->length > 0
             || $dom->getElementsByTagName('dl')->length > 0;

    return [
        makeCheck('C1', $h1Count === 1, 2),
        makeCheck('C2', $hierarchyOk, 2),
        makeCheck('C3', $hasMain || $hasArticle, 1),
        makeCheck('C4', $altOk, 1),
        makeCheck('C5', !$hasGeneric, 1),
        makeCheck('C6', $hasLists, 1),
    ];
}

// ─── JSON-LD (D1-D10) ────────────────────────────────────────────────────────

function checkJsonLd(array $jsonLdBlocks, DOMDocument $dom): array {
    $hasAnyBlock = count($jsonLdBlocks) > 0;

    // D1: @graph
    $hasGraph = false;
    foreach ($jsonLdBlocks as $block) {
        if (isset($block['@graph'])) { $hasGraph = true; break; }
    }

    // D2: knowsAbout
    $hasKnowsAbout = false;
    foreach ($jsonLdBlocks as $block) {
        if (jsonLdHasProperty($block, 'knowsAbout')) { $hasKnowsAbout = true; break; }
    }

    // D3: sameAs with Wikidata
    $hasSameAsWikidata = false;
    foreach ($jsonLdBlocks as $block) {
        if (jsonLdContainsValue($block, 'wikidata.org')) { $hasSameAsWikidata = true; break; }
    }

    // D4: isBasedOn
    $hasIsBasedOn = false;
    foreach ($jsonLdBlocks as $block) {
        if (jsonLdHasProperty($block, 'isBasedOn')) { $hasIsBasedOn = true; break; }
    }

    // D5: citation
    $hasCitation = false;
    foreach ($jsonLdBlocks as $block) {
        if (jsonLdHasProperty($block, 'citation')) { $hasCitation = true; break; }
    }

    // D6: speakable
    $hasSpeakable = false;
    foreach ($jsonLdBlocks as $block) {
        if (jsonLdHasProperty($block, 'speakable')) { $hasSpeakable = true; break; }
    }

    // D7: Person with memberOf
    $hasPersonMemberOf = false;
    foreach ($jsonLdBlocks as $block) {
        if (jsonLdHasType($block, 'Person') && jsonLdHasProperty($block, 'memberOf')) {
            $hasPersonMemberOf = true;
            break;
        }
    }

    // D8: Person schema + visible byline
    $hasPerson = false;
    foreach ($jsonLdBlocks as $block) {
        if (jsonLdHasType($block, 'Person')) { $hasPerson = true; break; }
    }
    // Check for visible author byline in DOM
    $hasByline = false;
    foreach (['author', 'byline', 'author-name'] as $class) {
        $xpath = new DOMXPath($dom);
        $nodes = $xpath->query("//*[contains(@class, '{$class}')]");
        if ($nodes->length > 0) { $hasByline = true; break; }
    }
    // Also check rel="author"
    if (!$hasByline) {
        $links = $dom->getElementsByTagName('a');
        foreach ($links as $link) {
            if ($link->getAttribute('rel') === 'author') { $hasByline = true; break; }
        }
    }

    // D9: dateModified recent (< 365 days)
    $hasRecentDate = false;
    foreach ($jsonLdBlocks as $block) {
        $date = findJsonLdValue($block, 'dateModified');
        if ($date) {
            $ts = strtotime($date);
            if ($ts && $ts >= strtotime('-365 days')) {
                $hasRecentDate = true;
                break;
            }
        }
    }

    // D10: Valid JSON-LD with @context
    $allValid = $hasAnyBlock;
    if ($hasAnyBlock) {
        foreach ($jsonLdBlocks as $block) {
            if (!isset($block['@context'])) {
                $allValid = false;
                break;
            }
        }
    }

    return [
        makeCheck('D1', $hasGraph, 4),
        makeCheck('D2', $hasKnowsAbout, 3),
        makeCheck('D3', $hasSameAsWikidata, 3),
        makeCheck('D4', $hasIsBasedOn, 3),
        makeCheck('D5', $hasCitation, 2),
        makeCheck('D6', $hasSpeakable, 2),
        makeCheck('D7', $hasPersonMemberOf, 2),
        makeCheck('D8', $hasPerson && $hasByline, 2),
        makeCheck('D9', $hasRecentDate, 2),
        makeCheck('D10', $allValid, 2),
    ];
}

// ─── Semantic (E1-E3) ────────────────────────────────────────────────────────

function checkSemantic(DOMDocument $dom, array $jsonLdBlocks): array {
    // E1: Citations / blockquote
    $hasBlockquote = $dom->getElementsByTagName('blockquote')->length > 0;
    $hasCite = $dom->getElementsByTagName('cite')->length > 0;

    // E2: Statistical density >= 1 per 200 words
    $body = $dom->getElementsByTagName('body');
    $text = $body->length > 0 ? $body->item(0)->textContent : '';
    $wordCount = str_word_count($text);
    $statCount = preg_match_all('/\d+[\.,]?\d*\s*[%€$£]|\b\d{2,}[\.,]\d+\b/', $text);
    $statDensityOk = $wordCount > 0 && $statCount > 0 && ($statCount / $wordCount * 200) >= 1;

    // E3: FAQPage schema
    $hasFaq = false;
    foreach ($jsonLdBlocks as $block) {
        if (jsonLdHasType($block, 'FAQPage') || jsonLdHasType($block, 'Question')) {
            $hasFaq = true;
            break;
        }
    }

    return [
        makeCheck('E1', $hasBlockquote || $hasCite, 3),
        makeCheck('E2', $statDensityOk, 2),
        makeCheck('E3', $hasFaq, 1),
    ];
}


// ═════════════════════════════════════════════════════════════════════════════
// CLI MODE
// ═════════════════════════════════════════════════════════════════════════════

if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === realpath(__FILE__)) {
    _geoScoreCli($argv);
}

function _geoScoreCli(array $argv): void {
    $url    = null;
    $lang   = 'en';
    $json   = false;

    foreach (array_slice($argv, 1) as $arg) {
        if (str_starts_with($arg, '--lang=')) {
            $lang = substr($arg, 7) === 'fr' ? 'fr' : 'en';
        } elseif ($arg === '--json') {
            $json = true;
        } elseif ($arg === '--help' || $arg === '-h') {
            _geoScoreUsage();
            exit(0);
        } elseif (!str_starts_with($arg, '-')) {
            $url = $arg;
        }
    }

    if ($url === null) {
        _geoScoreUsage();
        exit(1);
    }

    try {
        $result = geoScore($url, $lang);
    } catch (Throwable $e) {
        fwrite(STDERR, "\033[31mError:\033[0m " . $e->getMessage() . "\n");
        exit(1);
    }

    if ($json) {
        echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
        exit(0);
    }

    // ── Colored ANSI output ──────────────────────────────────────────────────

    $score = $result['score'];
    if ($score >= 70) {
        $scoreColor = "\033[32m"; // green
    } elseif ($score >= 40) {
        $scoreColor = "\033[33m"; // yellow
    } else {
        $scoreColor = "\033[31m"; // red
    }

    echo "\n";
    echo "  {$scoreColor}GEO Score: {$result['score']}/100\033[0m\n";
    echo "  Domain:   {$result['domain']}\n";
    echo "  Duration: {$result['duration_ms']}ms\n";
    echo "\n";

    // Family summary
    foreach ($result['families'] as $family) {
        $label = is_array($family['label']) ? $family['label'][$lang] : $family['label'];
        $pct   = $family['max'] > 0 ? (int)round($family['score'] / $family['max'] * 100) : 0;

        // Progress bar (20 chars wide)
        $filled = (int)round($pct / 5);
        $empty  = 20 - $filled;
        $bar    = str_repeat("\xe2\x96\x88", $filled) . str_repeat("\xe2\x96\x91", $empty);

        if ($pct >= 80) {
            $barColor = "\033[32m";
        } elseif ($pct >= 50) {
            $barColor = "\033[33m";
        } else {
            $barColor = "\033[31m";
        }

        printf("  %-20s %2d/%-3d {$barColor}%s\033[0m %3d%%\n", $label, $family['score'], $family['max'], $bar, $pct);
    }

    echo "\n";

    // Individual checks
    foreach ($result['checks'] as $check) {
        $icon  = $check['passed'] ? "\033[32m✓\033[0m" : "\033[31m✗\033[0m";
        $score = $check['passed']
            ? "\033[32m{$check['score']}/{$check['max']}\033[0m"
            : "\033[31m{$check['score']}/{$check['max']}\033[0m";
        $name  = $check['name'] ?? $check['key'];

        printf("  %s %-4s %s  %s\n", $icon, $check['key'], $score, $name);

        // Show tip for failed checks
        if (!$check['passed'] && !empty($check['tip'])) {
            echo "              \033[2m→ {$check['tip']}\033[0m\n";
        }
    }

    echo "\n";
    exit(0);
}

function _geoScoreUsage(): void {
    echo <<<'USAGE'

  GEO Score — Open Source GEO audit tool
  32 criteria across 7 families, scored /100

  Usage:
    php geo-score.php <url> [--lang=en|fr] [--json]

  Options:
    --lang=en|fr   Tip language (default: en)
    --json         Output raw JSON instead of colored terminal output
    -h, --help     Show this help

  Examples:
    php geo-score.php https://example.com
    php geo-score.php https://example.com --lang=fr
    php geo-score.php https://example.com --json

USAGE;
}
