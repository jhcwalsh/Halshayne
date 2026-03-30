<?php
session_start();

// Session timeout: 2 hours
define('SESSION_TIMEOUT', 7200);

if (empty($_SESSION['dataroom_auth'])) {
  header('Location: index.php');
  exit;
}

if (isset($_SESSION['dataroom_time']) && (time() - $_SESSION['dataroom_time']) > SESSION_TIMEOUT) {
  session_destroy();
  header('Location: index.php?error=timeout');
  exit;
}

// Scan docs directory
$docs_dir = __DIR__ . '/docs/';
$docs = [];

if (is_dir($docs_dir)) {
  $files = scandir($docs_dir);
  foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;
    $filepath = $docs_dir . $file;
    if (is_file($filepath)) {
      $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
      $docs[] = [
        'name' => $file,
        'size' => filesize($filepath),
        'ext'  => $ext,
      ];
    }
  }
}

function format_size($bytes) {
  if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
  if ($bytes >= 1024)    return round($bytes / 1024, 0) . ' KB';
  return $bytes . ' B';
}

function doc_icon($ext) {
  $icons = [
    'pdf'  => '📄',
    'doc'  => '📝',
    'docx' => '📝',
    'xls'  => '📊',
    'xlsx' => '📊',
    'jpg'  => '🖼',
    'jpeg' => '🖼',
    'png'  => '🖼',
    'zip'  => '📦',
    'mp4'  => '🎬',
  ];
  return $icons[$ext] ?? '📎';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dataroom — Hal Shayne</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dataroom-page">

  <div class="top-bar">
    <span class="logo">Hal Shayne — Dataroom</span>
    <div style="display:flex;gap:20px;align-items:center;">
      <a href="../index.html">&larr; Property</a>
      <a href="logout.php">Log out</a>
    </div>
  </div>

  <div class="dashboard-wrap">
    <h2>Property Documents</h2>
    <p class="intro">All documents below are confidential. Do not distribute without authorisation.</p>

    <?php if (empty($docs)): ?>
      <div class="no-docs">
        <p>&#128274; No documents have been uploaded yet.</p>
        <p style="margin-top:8px;font-size:13px;">Check back soon.</p>
      </div>
    <?php else: ?>
      <ul class="doc-list">
        <?php foreach ($docs as $doc): ?>
          <li class="doc-item">
            <div class="doc-info">
              <span class="doc-icon"><?= doc_icon($doc['ext']) ?></span>
              <div>
                <div class="doc-name"><?= htmlspecialchars($doc['name']) ?></div>
                <div class="doc-size"><?= format_size($doc['size']) ?></div>
              </div>
            </div>
            <a
              href="download.php?file=<?= urlencode($doc['name']) ?>"
              class="btn btn-secondary"
              download
            >Download</a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>

</body>
</html>
