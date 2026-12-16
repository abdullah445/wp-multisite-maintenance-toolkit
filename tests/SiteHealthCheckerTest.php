<?php
declare(strict_types=1);
require __DIR__ . '/../src/SiteHealthChecker.php';

$sites = [
    ['name' => 'Demo Shop', 'url' => 'https://example.com', 'https' => true,  'php' => '8.2', 'plugins' => 18],
    ['name' => 'Demo Blog', 'url' => 'http://example.org',  'https' => false, 'php' => '7.4', 'plugins' => 55],
];
$checker = new SiteHealthChecker($sites);
assert($checker->healthyCount() === 1);
$report = $checker->report();
assert($report[0]['issues'] === []);
assert(count($report[1]['issues']) === 3);
echo "All tests passed\n";
