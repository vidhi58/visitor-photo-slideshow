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
        $photos = array_reverse($data[$visitorId]['photos']);   // newest first
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Photos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="top">
  <div class="card wide">
    <div class="head">
      <h1>My Photos</h1>
      <?php if (count($photos) > 0): ?>
        <span class="count"><?= count($photos) ?> photo<?= count($photos) === 1 ? '' : 's' ?></span>
      <?php endif; ?>
    </div>

    <?php if (count($photos) === 0): ?>
      <div class="empty">
        <span class="big-icon">🖼️</span>
        No photos found for this browser.
      </div>
    <?php else: ?>
      <p class="msg">Hello, <?= htmlspecialchars($name) ?>. Delete any photo you don't want shown on the screen.</p>
      <div class="gallery">
        <?php foreach ($photos as $p): ?>
          <div class="photo-card">
            <img src="uploads/<?= htmlspecialchars($p['file']) ?>" alt="Your photo">
            <div class="info">
              <span class="date"><?= htmlspecialchars(date('d M Y, H:i', strtotime($p['uploaded_at']))) ?></span>
              <form action="delete.php" method="POST" onsubmit="return confirm('Delete this photo?');">
                <input type="hidden" name="file" value="<?= htmlspecialchars($p['file']) ?>">
                <button type="submit" class="btn-delete">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="footer-links">
      <a class="btn" href="index.php">Upload more photos</a>
      <a class="btn secondary" href="slideshow.php" target="_blank">Open the slideshow</a>
    </div>
  </div>
</body>
</html>