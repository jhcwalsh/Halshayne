<?php
session_start();

// Must be authenticated
if (empty($_SESSION['dataroom_auth'])) {
  header('HTTP/1.1 403 Forbidden');
  exit('Access denied.');
}

$filename = isset($_GET['file']) ? basename($_GET['file']) : '';
$filepath = __DIR__ . '/docs/' . $filename;

// Validate: file must exist inside docs/ and not be a directory
if ($filename === '' || !is_file($filepath)) {
  header('HTTP/1.1 404 Not Found');
  exit('File not found.');
}

// Serve the file as a download
$mime = mime_content_type($filepath) ?: 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . addslashes($filename) . '"');
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: private, no-cache, no-store');
header('Pragma: no-cache');
ob_clean();
flush();
readfile($filepath);
exit;
