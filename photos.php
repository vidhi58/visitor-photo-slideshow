<?php
header('Content-Type: application/json');
header('Cache-Control: no-store');

$dataFile = __DIR__ . '/data/visitors.json';
$photos = [];

if (is_file($dataFile)) {
    $fp = fopen($dataFile, 'r');
    if ($fp !== false) {
        flock($fp, LOCK_SH);                   // wait if an upload is writing
        $data = json_decode(stream_get_contents($fp), true);
        flock($fp, LOCK_UN);
        fclose($fp);
    } else {
        $data = null;
    }

    if (is_array($data)) {
        foreach ($data as $visitor) {
            foreach ($visitor['photos'] as $photo) {
                if (is_file(__DIR__ . '/uploads/' . $photo['file'])) {
                    $photos[] = [
                        'file' => $photo['file'],
                        'name' => $visitor['name'],
                        'uploaded_at' => $photo['uploaded_at'],
                    ];
                }
            }
        }
    }
}

usort($photos, fn($a, $b) => strcmp($a['uploaded_at'], $b['uploaded_at']));
echo json_encode($photos);