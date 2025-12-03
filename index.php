<?php

$config = require __DIR__ . '/config.php';
require __DIR__ . '/db.php';

// ---------------------
// 1. Inputs
// ---------------------
$mac = $_GET['mac'] ?? null;
$file = $_GET['file'] ?? null;

if (!$mac || !$file) {
    http_response_code(400);
    die("Missing mac/file");
}

// ---------------------
// 2. Sanitize MAC
// ---------------------
$mac = strtolower(preg_replace('/[^a-f0-9]/', '', $mac));

// ---------------------
// 3. Fetch device
// ---------------------
$stmt = db()->prepare("SELECT * FROM devices WHERE mac = ?");
$stmt->execute([$mac]);
$device = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$device) {
    http_response_code(403);
    die("Device not registered");
}

// ---------------------
// 4. Load template
// ---------------------
$template_path = $config['templates_path'] . "/{$device['vendor']}/" . $file;

if (!file_exists($template_path)) {
    http_response_code(404);
    die("Template not found");
}

$template = file_get_contents($template_path);

// ---------------------
// 5. Replace variables
// ---------------------
$vars = [
    '{{MAC}}' => $mac,
    '{{DISPLAY}}' => $device['display_name'],
    '{{USER}}' => $device['sip_user'],
    '{{PASS}}' => $device['sip_pass'],
    '{{SERVER}}' => $device['sip_server'],
    '{{PORT}}' => $device['sip_port'],
    '{{MODEL}}' => $device['model'],
    '{{VENDOR}}' => $device['vendor'],
];

$template = strtr($template, $vars);

// ---------------------
// 6. Output to device
// ---------------------
header("Content-Type: text/plain");
echo $template;

// ---------------------
// 7. Log
// ---------------------
file_put_contents(
    $config['log_file'],
    date("Y-m-d H:i:s") . " - $mac requested $file\n",
    FILE_APPEND
);
