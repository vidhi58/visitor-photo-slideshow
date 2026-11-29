<?php
// ---------- Settings ----------
$maxBytes  = 5 * 1024 * 1024;   // 5 MB per photo
$maxFiles  = 5;                 // photos per upload
$allowed   = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$uploadDir = __DIR__ . '/uploads/';
$dataDir   = __DIR__ . '/data/';
$dataFile  = $dataDir . 'visitors.json';

if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
    fail('Could not prepare the photo upload directory.');
}
if (!is_dir($dataDir) && !mkdir($dataDir, 0775, true) && !is_dir($dataDir)) {
    fail('Could not prepare the visitor data directory.');
}

function fail($message) {
    http_response_code(400);
    echo "<p>Error: " . htmlspecialchars($message) . "</p>";
    echo "<p><a href='index.php'>Go back</a></p>";
    exit;
}

// ---------- 1. Check the request ----------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail('Please use the upload form.');
}

$name = trim($_POST['name'] ?? '');
$nameLength = function_exists('mb_strlen') ? mb_strlen($name) : strlen($name);
if ($name === '' || $nameLength > 50) {
    fail('Please enter a name (maximum 50 characters).');
}

if (($_POST['consent'] ?? '') !== 'yes') {
    fail('You must agree to show your photos publicly.');
}

if (empty($_FILES['photos']['name'][0])) {
    fail('Please choose at least one photo.');
}

$files = $_FILES['photos'];
$count = count($files['name']);
if ($count > $maxFiles) {
    fail("You can upload at most $maxFiles photos at a time.");
}

// ---------- 2. Check every file BEFORE saving anything ----------
$finfo   = new finfo(FILEINFO_MIME_TYPE);
$checked = [];

for ($i = 0; $i < $count; $i++) {
    if ($files['error'][$i] === UPLOAD_ERR_INI_SIZE || $files['error'][$i] === UPLOAD_ERR_FORM_SIZE) {
        fail('A photo is too large. The limit is 5 MB per photo.');
    }
    if ($files['error'][$i] !== UPLOAD_ERR_OK) {
        fail('A photo failed to upload. Please try again.');
    }
    if ($files['size'][$i] > $maxBytes) {
        fail('A photo is too large. The limit is 5 MB per photo.');
    }

    $tmp  = $files['tmp_name'][$i];
    $mime = $finfo->file($tmp);                 // real type, from the file content
    if (!isset($allowed[$mime])) {
        fail('Only JPG, PNG and WebP photos are allowed.');
    }
    if (@getimagesize($tmp) === false) {        // rejects fake or corrupt images
        fail('One of the files is not a valid image.');
    }

    $checked[] = ['tmp' => $tmp, 'ext' => $allowed[$mime]];
}

// ---------- 3. Identify the visitor with a cookie ----------
$visitorId = $_COOKIE['visitor_id'] ?? '';
if (!preg_match('/^[a-f0-9]{32}$/', $visitorId)) {
    $visitorId = bin2hex(random_bytes(16));     // new visitor
}
setcookie('visitor_id', $visitorId, [
    'expires'  => time() + 365 * 24 * 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// ---------- 4. Save the photos with random file names ----------
$saved = [];
foreach ($checked as $item) {
    $newName = bin2hex(random_bytes(16)) . '.' . $item['ext'];
    if (!move_uploaded_file($item['tmp'], $uploadDir . $newName)) {
        fail('Could not save a photo. Please try again.');
    }
    $saved[] = $newName;
}

// ---------- 5. Record them in visitors.json (locked, so two uploads don't clash) ----------
$fp = fopen($dataFile, 'c+');
if ($fp === false) {
    fail('Could not open the visitor data file.');
}
flock($fp, LOCK_EX);

$json = stream_get_contents($fp);
$data = $json ? json_decode($json, true) : [];
if (!is_array($data)) {
    $data = [];
}

if (!isset($data[$visitorId])) {
    $data[$visitorId] = ['name' => $name, 'photos' => []];
}
$data[$visitorId]['name'] = $name;
foreach ($saved as $file) {
    $data[$visitorId]['photos'][] = ['file' => $file, 'uploaded_at' => date('c')];
}

ftruncate($fp, 0);
rewind($fp);
fwrite($fp, json_encode($data, JSON_PRETTY_PRINT));
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

echo "<h1>Thank you, " . htmlspecialchars($name) . "!</h1>";
echo "<p>Your " . count($saved) . " photo(s) were uploaded.</p>";
echo "<p><a href='index.php'>Upload more</a></p>";