<?php
declare(strict_types=1);

/**
 * Demo utility: checks a list of sites for basic health signals.
 * Original demo code with fake data — no client code or credentials.
 */
final class SiteHealthChecker
{
    /** @param array<int,array{name:string,url:string,https:bool,php:string,plugins:int}> $sites */
    public function __construct(private array $sites) {}

    /** @return array<int,array{name:string,issues:array<int,string>}> */
    public function report(): array
    {
        $report = [];
        foreach ($this->sites as $site) {
            $issues = [];
            if (!$site['https']) {
                $issues[] = 'HTTPS not enabled';
            }
            if (version_compare($site['php'], '8.1', '<')) {
                $issues[] = 'PHP version below 8.1: ' . $site['php'];
            }
            if ($site['plugins'] > 40) {
                $issues[] = 'High plugin count: ' . $site['plugins'];
            }
            $report[] = ['name' => $site['name'], 'issues' => $issues];
        }
        return $report;
    }

    public function healthyCount(): int
    {
        return count(array_filter($this->report(), fn ($r) => $r['issues'] === []));
    }
}
