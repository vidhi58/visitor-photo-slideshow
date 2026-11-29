<?php
$dataFile = __DIR__ . '/data/visitors.json';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Use the delete button on the My Photos page.');
}

$visitorId = $_COOKIE['visitor_id'] ?? '';
$file      = $_POST['file'] ?? '';

// Only accept the exact file-name format we create in upload.php
if (!preg_match('/^[a-f0-9]{32}$/', $visitorId) ||
    !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $file)) {
    http_response_code(400);
    exit('Invalid request.');
}

$fp = fopen($dataFile, 'c+');
flock($fp, LOCK_EX);

$data = json_decode(stream_get_contents($fp), true);
$deleted = false;

if (is_array($data) && isset($data[$visitorId])) {
    foreach ($data[$visitorId]['photos'] as $i => $p) {
        if ($p['file'] === $file) {                 // the photo must belong to THIS visitor
            unset($data[$visitorId]['photos'][$i]);
            $data[$visitorId]['photos'] = array_values($data[$visitorId]['photos']);
            @unlink(__DIR__ . '/uploads/' . $file);
            $deleted = true;
            break;
        }
    }
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT));
    fflush($fp);
}

flock($fp, LOCK_UN);
fclose($fp);

if (!$deleted) {
    http_response_code(404);
    exit('Photo not found.');
}
header('Location: myphotos.php');
exit;