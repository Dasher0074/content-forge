<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

$checks = [];

$configPath = getenv('GEMINI_CONFIG_PATH') ?: dirname(__DIR__) . '/../_private/gemini-config.php';
$checks['config'] = is_file($configPath) ? 'ok' : 'missing';

$hooksPath = __DIR__ . '/hooks.json';
$hooksCount = 0;
if (is_file($hooksPath)) {
    $decoded = json_decode((string) file_get_contents($hooksPath), true);
    if (is_array($decoded)) {
        $hooksCount = count($decoded);
    }
}
$checks['hooks'] = $hooksCount > 50 ? 'ok' : 'missing_or_small';

$promptPath = __DIR__ . '/jjc-system-prompt.txt';
$checks['system_prompt'] = is_file($promptPath) ? 'ok' : 'missing';

echo json_encode([
    'ok' => ($checks['config'] === 'ok' && $checks['hooks'] === 'ok' && $checks['system_prompt'] === 'ok'),
    'checks' => $checks,
    'hooksCount' => $hooksCount,
    'timestamp' => date('c'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
