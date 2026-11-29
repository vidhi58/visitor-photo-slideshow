<?php
$visitorId = $_COOKIE['visitor_id'] ?? '';
$photos = [];
$name = '';

if (preg_match('/^[a-f0-9]{32}$/', $visitorId) && is_file(__DIR__ . '/data/visitors.json')) {
    $fp = fopen(__DIR__ . '/data/visitors.json', 'r');
    flock($fp, LOCK_SH);
    $data = json_decode(stream_get_contents($fp), true);
    flock($fp, LOCK_UN);
    fclose($fp);

    if (is_array($data) && isset($data[$visitorId])) {
        $name = $data[$visitorId]['name'];
        $photos = $data[$visitorId]['photos'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>My Photos</title>
  <style>
    .photo { display: inline-block; margin: 10px; text-align: center; }
    .photo img { max-width: 200px; max-height: 200px; display: block; }
  </style>
</head>
<body>
  <h1>My Photos</h1>

  <?php if (count($photos) === 0): ?>
    <p>No photos found for this browser.</p>
  <?php else: ?>
    <p>Hello, <?= htmlspecialchars($name) ?>. These are your photos. Delete any you don't want shown.</p>
    <?php foreach ($photos as $p): ?>
      <div class="photo">
        <img src="uploads/<?= htmlspecialchars($p['file']) ?>">
        <form action="delete.php" method="POST" onsubmit="return confirm('Delete this photo?');">
          <input type="hidden" name="file" value="<?= htmlspecialchars($p['file']) ?>">
          <button type="submit">Delete</button>
        </form>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <p><a href="index.php">Upload more photos</a></p>
</body>
</html>