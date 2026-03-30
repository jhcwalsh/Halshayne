<?php
session_start();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php');
  exit;
}

/**
 * HMAC-SHA256 of the dataroom password.
 * Salt: hs_dr_salt_8f3k2p
 * Password: Hs8#Maple24!
 *
 * To update the password, compute:
 *   hash_hmac('sha256', 'YOUR_NEW_PASSWORD', 'hs_dr_salt_8f3k2p')
 * and replace DATAROOM_HASH below.
 */
define('DATAROOM_SALT', 'hs_dr_salt_8f3k2p');
define('DATAROOM_HASH', '1341f4f401cbff2806e16c1aece119908161348c068f54471b667f16be7fff38');

$submitted = isset($_POST['password']) ? (string) $_POST['password'] : '';
$submitted_hash = hash_hmac('sha256', $submitted, DATAROOM_SALT);

if (hash_equals(DATAROOM_HASH, $submitted_hash)) {
  $_SESSION['dataroom_auth'] = true;
  $_SESSION['dataroom_time'] = time();
  header('Location: dashboard.php');
  exit;
} else {
  // Delay to slow brute-force attempts
  sleep(1);
  header('Location: index.php?error=1');
  exit;
}
