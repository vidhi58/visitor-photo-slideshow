<?php
// Draws a simple styled result page (success or error).
function render_page($title, $heading, $message, $kind = 'info', $links = []) {
    $icons = ['success' => '✅', 'error' => '⚠️', 'info' => 'ℹ️'];
    $icon  = $icons[$kind] ?? $icons['info'];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card <?= htmlspecialchars($kind) ?>">
    <div class="big-icon"><?= $icon ?></div>
    <h1><?= htmlspecialchars($heading) ?></h1>
    <p class="msg"><?= htmlspecialchars($message) ?></p>
    <div class="actions">
      <?php foreach ($links as $i => $link): ?>
        <a class="btn <?= $i > 0 ? 'secondary' : '' ?>" href="<?= htmlspecialchars($link[0]) ?>"><?= htmlspecialchars($link[1]) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
<?php
}