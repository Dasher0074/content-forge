<?php
declare(strict_types=1);

/**
 * Odczyt metryk z ZRZUTU EKRANU pulpitu profesjonalnego (Instagram) przez Gemini Vision.
 * POST multipart: plik (png/jpg, do 2 MB), cel (wzrost|rozgrzanie|lista|launch)
 * Zwraca: { ok, metryki: {obserwujacy, zasieg, odwiedziny, interakcje, okres}, uwaga }
 * NIC nie zapisuje - zapis robi front do klucza cel_cyklu.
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
    $plik = $_FILES['plik'] ?? null;
    if (!$plik || ($plik['error'] ?? 1) !== UPLOAD_ERR_OK) throw new InvalidArgumentException('Nie udało się odebrać zrzutu.', 400);
    if (($plik['size'] ?? 0) > 2 * 1024 * 1024) throw new InvalidArgumentException('Zrzut jest za duży (limit 2 MB). Zrób zrzut samego panelu, nie całego ekranu.', 413);
    $mime = mime_content_type((string) $plik['tmp_name']);
    if (!in_array($mime, ['image/png', 'image/jpeg', 'image/webp'], true)) throw new InvalidArgumentException('Obsługiwane formaty: PNG, JPG, WEBP.', 400);
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji AI.', 500);
    $config = require $configPath;

    $system = <<<TXT
Czytasz ZRZUT EKRANU statystyk konta na Instagramie (pulpit profesjonalny / Insights / statystyki odbiorcow - po polsku albo po angielsku).
Wyciagnij WSZYSTKO, co realnie widac. Liczby zwracaj jako LICZBY CALKOWITE bez separatorow ("60,5 tys." -> 60500, "1,2 mln" -> 1200000, "12.4K" -> 12400).
Czego NIE MA na zrzucie - zwroc null (liczby) albo pusta liste/string. NICZEGO nie zgaduj i nie licz samodzielnie.

Zwroc WYLACZNIE JSON:
{
  "obserwujacy": liczba obserwujacych albo null,
  "zasieg": zasieg / konta z dotarciem albo null,
  "wyswietlenia": wyswietlenia (views), jesli osobno widoczne, albo null,
  "odwiedziny": odwiedziny profilu albo null,
  "interakcje": interakcje / konta interagujace albo null,
  "nowi_obserwujacy": przyrost obserwujacych w okresie, jesli widoczny, albo null,
  "okres": "okres widoczny na zrzucie" albo "",
  "odbiorcy": {
    "wiek_dominujacy": "np. 25-34" albo "",
    "wiek_rozklad": [{"przedzial": "18-24", "procent": 12.5}] albo [],
    "plec": {"kobiety": procent albo null, "mezczyzni": procent albo null},
    "miasta": ["top miasta w kolejnosci"] albo [],
    "kraje": ["top kraje"] albo [],
    "najaktywniejsze_godziny": "np. 18:00-21:00" albo "",
    "najaktywniejsze_dni": "np. wtorek, czwartek" albo ""
  },
  "uwaga": "jedno zdanie, jesli cos niejednoznaczne; pusty string, gdy jasne"
}
TXT;
    $payload = [
        'system_instruction' => ['parts' => [['text' => $system]]],
        'contents' => [['role' => 'user', 'parts' => [
            ['inlineData' => ['mimeType' => $mime, 'data' => base64_encode((string) file_get_contents((string) $plik['tmp_name']))]],
            ['text' => 'Odczytaj metryki z tego zrzutu. Odpowiedz wyłącznie JSON.'],
        ]]],
        'generationConfig' => ['temperature' => 0.1, 'maxOutputTokens' => 2048, 'responseMimeType' => 'application/json'],
    ];
    $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/gemini-pro-latest:generateContent?key=' . $config['api_key']);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode($payload), CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 60]);
    $raw = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    if ($err) throw new RuntimeException("Błąd połączenia z AI: {$err}", 502);
    if ($code !== 200) throw new RuntimeException("AI zwróciło błąd (HTTP {$code}). Spróbuj ponownie.", 502);
    $json = json_decode((string) $raw, true);
    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (function_exists('logToolUsage')) logToolUsage('metryki_screen', 'odczyt', (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), $json['candidates'][0]['finishReason'] ?? 'UNKNOWN', 'gemini-pro-latest', ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
    $clean = trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim((string) $text)));
    $d = json_decode($clean, true);
    if (!is_array($d) && preg_match('/\{[\s\S]*\}/u', $clean, $m)) $d = json_decode($m[0], true);
    if (!is_array($d)) throw new RuntimeException('AI nie odczytało zrzutu. Spróbuj wyraźniejszy zrzut samego panelu.', 502);
    $met = [];
    foreach (['obserwujacy', 'zasieg', 'wyswietlenia', 'odwiedziny', 'interakcje', 'nowi_obserwujacy'] as $k) {
        $v = $d[$k] ?? null;
        $met[$k] = (is_int($v) || is_float($v) || (is_string($v) && preg_match('/^\d+$/', $v))) ? (int) $v : null;
    }
    $o = is_array($d['odbiorcy'] ?? null) ? $d['odbiorcy'] : [];
    $czysc = static fn($t, $n = 60) => mb_substr(trim(str_replace(['—', '–'], '-', (string) $t)), 0, $n);
    $odb = [
        'wiek_dominujacy' => $czysc($o['wiek_dominujacy'] ?? ''),
        'wiek_rozklad' => array_values(array_filter(array_map(static function ($x) use ($czysc) {
            if (!is_array($x) || !isset($x['przedzial'])) return null;
            return ['przedzial' => $czysc($x['przedzial'], 20), 'procent' => is_numeric($x['procent'] ?? null) ? round((float) $x['procent'], 1) : null];
        }, is_array($o['wiek_rozklad'] ?? null) ? $o['wiek_rozklad'] : []))),
        'plec' => ['kobiety' => is_numeric($o['plec']['kobiety'] ?? null) ? round((float) $o['plec']['kobiety'], 1) : null,
                   'mezczyzni' => is_numeric($o['plec']['mezczyzni'] ?? null) ? round((float) $o['plec']['mezczyzni'], 1) : null],
        'miasta' => array_slice(array_values(array_filter(array_map(static fn($x) => $czysc($x, 40), is_array($o['miasta'] ?? null) ? $o['miasta'] : []), 'strlen')), 0, 5),
        'kraje' => array_slice(array_values(array_filter(array_map(static fn($x) => $czysc($x, 40), is_array($o['kraje'] ?? null) ? $o['kraje'] : []), 'strlen')), 0, 5),
        'najaktywniejsze_godziny' => $czysc($o['najaktywniejsze_godziny'] ?? ''),
        'najaktywniejsze_dni' => $czysc($o['najaktywniejsze_dni'] ?? ''),
    ];
    $maOdbiorcow = $odb['wiek_dominujacy'] || $odb['wiek_rozklad'] || $odb['plec']['kobiety'] !== null || $odb['miasta'] || $odb['najaktywniejsze_godziny'];
    $maLiczby = count(array_filter($met, static fn($v) => $v !== null)) > 0;
    if (!$maLiczby && !$maOdbiorcow) {
        throw new RuntimeException('Na zrzucie nie widać ani metryk, ani danych o odbiorcach. Zrób zrzut z pulpitu profesjonalnego (Statystyki albo Odbiorcy).', 422);
    }
    echo json_encode(['ok' => true, 'metryki' => $met, 'odbiorcy' => $maOdbiorcow ? $odb : null, 'okres' => $czysc($d['okres'] ?? ''), 'uwaga' => $czysc($d['uwaga'] ?? '', 200)], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $code = (int) $e->getCode();
    http_response_code($code >= 400 && $code < 600 ? $code : 500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
