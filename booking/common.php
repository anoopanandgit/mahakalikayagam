<?php
declare(strict_types=1);
session_start();
$config = require __DIR__ . '/config.php';

function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function cfg(): array { global $config; return $config; }
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $c = cfg();
    $dsn = 'mysql:host='.$c['db_host'].';dbname='.$c['db_name'].';charset=utf8mb4';
    $pdo = new PDO($dsn, $c['db_user'], $c['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function homam(string $slug): ?array {
    $all = cfg()['homams'];
    return isset($all[$slug]) ? $all[$slug] + ['slug'=>$slug] : null;
}
function inr(int $paise): string { return '₹'.number_format($paise / 100, 2); }
function booking_id(): string { return 'MKY-'.strtoupper(bin2hex(random_bytes(5))); }
function json_response(array $data, int $status=200): void {
    http_response_code($status); header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE); exit;
}
function razorpay_ready(): bool {
    $c=cfg();
    return strpos($c['razorpay_key_id'],'YOUR_')===false && strpos($c['razorpay_key_secret'],'YOUR_')===false;
}
function razorpay_request(string $method, string $path, ?array $payload=null): array {
    $c=cfg(); $ch=curl_init('https://api.razorpay.com/v1'.$path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER=>true, CURLOPT_CUSTOMREQUEST=>$method,
        CURLOPT_USERPWD=>$c['razorpay_key_id'].':'.$c['razorpay_key_secret'],
        CURLOPT_HTTPHEADER=>['Content-Type: application/json'],
        CURLOPT_TIMEOUT=>25,
    ]);
    if ($payload !== null) curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($payload));
    $body=curl_exec($ch); $status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE); $err=curl_error($ch); curl_close($ch);
    if ($body===false || $status<200 || $status>=300) throw new RuntimeException('Razorpay request failed: '.$err.' '.$body);
    $data=json_decode($body,true);
    if (!is_array($data)) throw new RuntimeException('Invalid payment gateway response');
    return $data;
}
function page_head(string $title): void {
    echo '<!doctype html><html lang="ml"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).'</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Malayalam:wght@400;500;600;700&family=Noto+Serif+Malayalam:wght@400;500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="booking.css"></head><body>';
}
function page_foot(): void { echo '<footer class="site-foot">മഹാകാളികായാഗം 2027 · പൗർണമിക്കാവ്</footer></body></html>'; }
