<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
use PHPMailer\PHPMailer\Exception;

try {
    if (empty($_POST["email"])) {
        die("Vul een e-mailadres in.");
    }

    $email = trim($_POST["email"]);

    require_once __DIR__ . '/app/Models/Conn.php';
    $pdo = new App\Models\Conn();

    $sql = "SELECT id FROM gebruikers WHERE emailadres = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    $timezone = 'Europe/Amsterdam';
    date_default_timezone_set($timezone);

    if (!$user) {
        die("Dit e-mailadres is niet bij ons bekend.<br><a href=\"index.php\" class=\"btn btn-secondary\">Terug</a>");
    }

    $token = bin2hex(random_bytes(16));
    $token_hash = hash("sha256", $token);
    $expiry = date("Y-m-d H:i:s", time() + 1800);

    $sql = "UPDATE gebruikers 
        SET reset_token_hash = ?, reset_token_expires_at = ? 
        WHERE emailadres = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token_hash, $expiry, $email]);

    if ($stmt->rowCount() > 0) {
        $mail = require __DIR__ . '/mailer.php';

        $mail->setFrom($_ENV['Mail_Email'], "Reset Service");
        $mail->addAddress($email); 
        $mail->Subject = "Wachtwoord resetten";
        $mail->isHTML(true);

        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'];
        $resetLink = "$protocol://$host/reset-token.php?token=$token";

        $mail->Body = <<<END
        <p>Beste gebruiker,</p>
        <p>Je hebt een verzoek gedaan om je wachtwoord te resetten. Klik op onderstaande link om een nieuw wachtwoord in te stellen:</p>
        <p><a href="$resetLink">Wachtwoord resetten</a></p>
        <p>Deze link is 30 minuten geldig.</p>
        END;
    try {
    $mail->send();
    echo "Er is een email verstuurd";
    } catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
        echo "";
    } else {
        echo "Dit e-mailadres is niet bij ons bekend.";
    }
} catch (PDOException $e) {
    echo "Fout: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <br>
    <a href="index.php" class="btn btn-secondary">Terug</a>
    </br>

</body>
</html>
<br>