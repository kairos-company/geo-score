<?php
/**
 * Example: using GEO Score as a library
 */
require_once __DIR__ . '/../geo-score.php';

$url = $argv[1] ?? 'https://example.com';
$result = geoScore($url, 'en');

echo "Score: {$result['score']}/100\n";
echo "Domain: {$result['domain']}\n\n";

foreach ($result['families'] as $family) {
    $label = is_array($family['label']) ? $family['label']['en'] : $family['label'];
    printf("  %-20s %d/%d\n", $label, $family['score'], $family['max']);
}
