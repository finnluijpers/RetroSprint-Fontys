<?php

namespace App\Models;

use App\Models\Conn;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Account extends Beveiliging
{

    private $conn;
    private $gebruiker;

    public function __construct()
    {
        $this->conn = new Conn();
        $this->gebruiker = $_SESSION['gebruiker'];
    }

    public function fetchGebruikerProfiel()
    {

        $q = "SELECT `profielfoto` FROM `gebruikers` WHERE id=:id";
        $stmt = $this->conn->prepare($q);
        $stmt->bindParam(':id', $this->gebruiker['id']);
        $stmt->execute();
        $result = $stmt->fetch();
        $pfp = $result['profielfoto'];

        if (!$pfp) {
            $pfp = 'assets/img/default.png';
        }

        return $pfp;
    }

    public function fetchGegevens()
    {
        $q = "SELECT * FROM `gebruikers` WHERE id=:id";
        $stmt = $this->conn->prepare($q);
        $stmt->bindParam(':id', $this->gebruiker['id']);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function update(?string $huidige_wachtwoord = null, ?string $nieuw_wachtwoord = null, ?string $herhaal_wachtwoord = null)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $huidige_wachtwoord = htmlspecialchars($huidige_wachtwoord);
        $nieuw_wachtwoord = htmlspecialchars($nieuw_wachtwoord);
        $herhaal_wachtwoord = htmlspecialchars($herhaal_wachtwoord);

        $profiel_foto = $_FILES['changePfp'] ?? null;
        
        if ($profiel_foto && $profiel_foto['tmp_name']) {
            $this->uploadProfielFoto($profiel_foto);
        }

        if ($nieuw_wachtwoord && $huidige_wachtwoord && $herhaal_wachtwoord) {
            $this->verwerkWachtwoordVerandering($huidige_wachtwoord, $nieuw_wachtwoord, $herhaal_wachtwoord);
        } else {
            return;
        }

        $_SESSION['succes'] = 'Accountgegevens zijn succesvol bijgewerkt.';
        header("Location: account.php");
        exit;
    }

    private function uploadProfielFoto($file)
    {
        if ($file['error'] === 0 && is_uploaded_file($file['tmp_name'])) {
            $imgContent = file_get_contents($file['tmp_name']);

            $stmt = $this->conn->prepare("UPDATE gebruikers SET profielfoto = :image WHERE id = :id");
            $stmt->bindParam(':image', $imgContent, \PDO::PARAM_LOB);
            $stmt->bindParam(':id', $this->gebruiker['id']);
            $stmt->execute();
        } else {
            $_SESSION['error'] = 'Fout bij uploaden van afbeelding.';
            header("Location: account.php");
            exit;
        }
    }


    private function verwerkWachtwoordVerandering($huidige_wachtwoord, $nieuw_wachtwoord, $herhaal_wachtwoord)
    {
        $stmt = $this->conn->prepare("SELECT wachtwoord FROM gebruikers WHERE id = ?");
        $stmt->execute([$this->gebruiker['id']]);
        $wachtwoord = $stmt->fetchColumn();

        if (!$wachtwoord || !password_verify($huidige_wachtwoord, $wachtwoord)) {
            $_SESSION['error'] = 'Huidig wachtwoord is onjuist.';
            header("Location: account.php");
            exit;
        }

        if ($nieuw_wachtwoord !== $herhaal_wachtwoord) {
            $_SESSION['error'] = 'Nieuw wachtwoord en herhaal wachtwoord komen niet overeen.';
            header("Location: account.php");
            exit;
        }

        $hashed_wachtwoord = password_hash($nieuw_wachtwoord, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE gebruikers SET wachtwoord = ? WHERE id = ?");
        $stmt->execute([$hashed_wachtwoord, $this->gebruiker['id']]);
    }
}