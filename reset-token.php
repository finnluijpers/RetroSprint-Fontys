<?php
$token = $_GET["token"] ?? '';
if (!$token) {
    die("Geen token opgegeven.");
}
$token_hash = hash("sha256", $token);

require_once __DIR__ . '/app/Models/Conn.php';
$pdo = new App\Models\Conn();

$timezone = 'Europe/Amsterdam';
date_default_timezone_set($timezone);

$sql = "SELECT id, emailadres, reset_token_expires_at FROM gebruikers WHERE reset_token_hash = ? AND reset_token_expires_at > NOW()";
$stmt = $pdo->prepare($sql);
$stmt->execute([$token_hash]);
$gebruiker = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$gebruiker) {
    die("Ongeldige of verlopen token.");
}

if (strtotime($gebruiker['reset_token_expires_at']) < time()) {
    die("De token is verlopen. Vraag een nieuwe aan.");
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Wachtwoord resetten</title>
</head>
<body>
<div class="container d-flex align-items-center justify-content-center vh-100">
  <div class="card p-3 rounded-3" style="width:375px;">
    <div class="card-body">
      <img src="assets/img/logo.png" width="275" alt="Logo" class="logo mb-3">

  <form method="POST" action="update-wachtwoord.php">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <div class="mt-3 text-start">
          <a href="index.php" class="link text-decoration-none">Terug</a>
        </div>

        <div class="mb-3">
          <label for="wachtwoord" class="form-label">Nieuw wachtwoord</label>
          <input type="password" name="wachtwoord" id="wachtwoord" class="form-control bg-transparent shadow-none" placeholder="Nieuw wachtwoord" required>
        </div>

        <div class="mb-3">
          <label for="wachtwoord_bevestigen" class="form-label">Bevestig wachtwoord</label>
          <input type="password" name="wachtwoord_bevestigen" id="wachtwoord_bevestigen" class="form-control bg-transparent shadow-none" placeholder="Bevestig wachtwoord" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-3">Wachtwoord veranderen</button>
      </form>
    </div>
  </div>
</div>

<script src="assets/js/validatie.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>