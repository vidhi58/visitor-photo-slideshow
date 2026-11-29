<?php
require __DIR__ . '/layout.php';

$dataFile = __DIR__ . '/data/visitors.json';

function stop($code, $heading, $message) {
    http_response_code($code);
    render_page('Delete problem', $heading, $message, 'error', [['myphotos.php', 'Back to my photos']]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    stop(405, 'Use the delete button', 'Please delete photos from the My Photos page.');
}

$visitorId = $_COOKIE['visitor_id'] ?? '';
$file      = $_POST['file'] ?? '';

// Only accept the exact file-name format we create in upload.php
if (!preg_match('/^[a-f0-9]{32}$/', $visitorId) ||
    !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $file)) {
    stop(400, 'Invalid request', 'This delete request is not valid.');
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
    stop(404, 'Photo not found', 'That photo does not exist, or it does not belong to you.');
}
header('Location: myphotos.php');
exit;