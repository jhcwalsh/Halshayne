<?php
session_start();

// Already logged in — go straight to dashboard
if (!empty($_SESSION['dataroom_auth'])) {
  header('Location: dashboard.php');
  exit;
}

$error = isset($_GET['error']) && $_GET['error'] === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dataroom Access — Hal Shayne</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dataroom-page">

  <div class="top-bar">
    <span class="logo">Hal Shayne</span>
    <a href="../index.html">&larr; Back to property</a>
  </div>

  <div class="login-wrap">
    <div class="login-card">
      <div class="lock-icon">&#128274;</div>
      <h2>Secure Dataroom</h2>
      <p class="subtitle">Enter the access password to view property documents.</p>

      <?php if ($error): ?>
        <div class="error-msg">Incorrect password. Please try again.</div>
      <?php endif; ?>

      <form method="POST" action="auth.php">
        <div class="form-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter access password"
            required
            autofocus
          >
        </div>
        <button type="submit" class="btn btn-primary">Access Documents</button>
      </form>

      <p class="back-link">Don't have the password? <a href="mailto:contact@halshayne.com">Contact us</a></p>
    </div>
  </div>

</body>
</html>
