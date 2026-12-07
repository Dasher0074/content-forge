<?php
declare(strict_types=1);

/**
 * Jedno zdanie wniosku dla dashboardu - z danych cyklu i plannera.
 * POST JSON: { dane: {...} } -> { ok, wniosek }
 */

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only']); exit; }

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

try {
    $payload = json_decode((string) file_get_contents('php://input'), true) ?: [];
    $dane = is_array($payload['dane'] ?? null) ? $payload['dane'] : [];
    if (!$dane) throw new InvalidArgumentException('Brak danych.', 400);
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji AI.', 500);
    $config = require $configPath;
    $system = <<<TXT
Jestes doradca na dashboardzie narzedzia do contentu. Dostajesz JSON z danymi cyklu tworcy na Instagramie.
Zwracasz JEDNO zdanie (maks. 30 slow) po polsku: werdykt + jedna konkretna rzecz do zrobienia w tym tygodniu, wynikajaca Z TYCH liczb.
Zasady: tylko dywiz "-", zero frazesow ("dzialaj dalej", "swietnie Ci idzie"), zero ogolnikow, liczby z danych, formy uniwersalne.
Przyklad dobrego: "Tempo +134/dzien nie dowiezie 100k - przy celu wzrost dorzuc 2 szerokokatne rolki, w kalendarzu na ten tydzien masz 0."
Zwroc WYLACZNIE JSON: {"wniosek": "..."}
TXT;
    $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/gemini-pro-latest:generateContent?key=' . $config['api_key']);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode([
        'system_instruction' => ['parts' => [['text' => $system]]],
        'contents' => [['role' => 'user', 'parts' => [['text' => "DANE:\n" . json_encode($dane, JSON_UNESCAPED_UNICODE) . "\n\nZwróć JSON."]]]],
        'generationConfig' => ['temperature' => 0.4, 'maxOutputTokens' => 1024, 'responseMimeType' => 'application/json'],
    ]), CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 45]);
    $raw = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    if ($code !== 200) throw new RuntimeException("AI zwróciło błąd (HTTP {$code}).", 502);
    $json = json_decode((string) $raw, true);
    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (function_exists('logToolUsage')) logToolUsage('cf_wniosek', 'wniosek', (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), $json['candidates'][0]['finishReason'] ?? 'UNKNOWN', 'gemini-pro-latest', ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
    $d = json_decode(trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim((string) $text))), true);
    $w = is_array($d) ? trim(str_replace(['—', '–'], '-', (string) ($d['wniosek'] ?? ''))) : '';
    if ($w === '') throw new RuntimeException('AI nie zwróciło wniosku.', 502);
    echo json_encode(['ok' => true, 'wniosek' => mb_substr($w, 0, 300)], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $code = (int) $e->getCode();
    http_response_code($code >= 400 && $code < 600 ? $code : 500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
