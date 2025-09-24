<?php

$token = $_POST["token"] ?? '';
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

if (empty($_POST["wachtwoord"]) || empty($_POST["wachtwoord_bevestigen"])) {
    die("Vul beide wachtwoordvelden in.");
}
if (!filter_var($gebruiker['emailadres'], FILTER_VALIDATE_EMAIL)) {
    die("Ongeldig emailadres.");
}
if ($_POST["wachtwoord"] !== $_POST["wachtwoord_bevestigen"]) {
    die("Wachtwoorden komen niet overeen.");
}

$wachtwoord_hash = password_hash($_POST["wachtwoord"], PASSWORD_DEFAULT);

$sql = "UPDATE gebruikers 
        SET wachtwoord = ?, reset_token_hash = NULL, reset_token_expires_at = NULL 
        WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$wachtwoord_hash, $gebruiker['id']]);

echo "Je wachtwoord is succesvol aangepast. Je kunt nu <a href='index.php'>inloggen</a>.";

?>