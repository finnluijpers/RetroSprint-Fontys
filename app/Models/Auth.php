<?php

namespace App\Models;

use App\Models\Conn;
use PDOException;

class Auth extends Beveiliging
{
    use Navigatie;

    private $conn;

    public function __construct()
    {
        $this->conn = new Conn();
        $this->genereerToken();
    }

    public function inloggen(string $email, string $wachtwoord)
    {
        if (!isset($_SESSION['hvhLogins'])) {
            $_SESSION['hvhLogins'] = 0;
        }

        if (isset($_COOKIE['login_blocked']) && $_COOKIE['login_blocked'] == true) {
            $this->displayError("Te veel inlogpogingen, probeer het later opnieuw.");
            return;
        }

        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }
        
        $email = htmlspecialchars($email);
        $wachtwoord = htmlspecialchars($wachtwoord);

        $data = [
            'email' => $email
        ];

        if($_SESSION['hvhLogins'] >= 3) {
            setcookie('login_blocked', true, time() + 120);
            $this->displayError("Te veel inlogpogingen, probeer het later opnieuw.");
            return;
        }

        try {
            $query = "SELECT * FROM gebruikers WHERE emailadres = :email";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);
            $gebruiker = $stmt->fetch();

            if ($gebruiker && password_verify($wachtwoord, $gebruiker['wachtwoord'])) {
                $_SESSION['gebruiker'] = $gebruiker;
                $_SESSION['hvhLogins'] = 0;
                header('Location: dashboard.php');
                exit;
            } else {
                $_SESSION['hvhLogins']++;
                $this->displayError("E-mailadres of wachtwoord is onjuist.");
            }
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }

        header('Location: dashboard.php');
        exit;
    }

    public function fetchGebruiker()
    {
        if (!isset($_SESSION['gebruiker'])) {
            $this->checkInlog();
        }

        $data = [
            'id' => $_SESSION['gebruiker']['id']
        ];

        try {
            $query = "SELECT * FROM gebruikers WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);
            $gebruiker = $stmt->fetch();

            return $gebruiker;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function fetchGebruikerId()
    {
        $data = [
            'id' => $_SESSION['gebruiker']['id']
        ];

        try {
            $query = "SELECT id FROM gebruikers WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);
            $gebruiker = $stmt->fetch();
            
            if(!$gebruiker){
                return false;
            }

            return $gebruiker['id'];
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function checkIfDocent()
    {
        $gebruiker = $this->fetchGebruiker();
        if($gebruiker['permissies'] == 'docent'){
            return true;
        } else {
            return false;
        }
    }

    public function fetchGebruikerTeamId() {
        if (!isset($_SESSION['gebruiker'])) {
            $this->checkInlog();
        }

        $data = [
            'id' => $this->fetchGebruikerId()
        ];

        try {
            $query = "SELECT teams.teamID FROM `teams` JOIN gebruikers ON teams.gebruikerID = gebruikers.id WHERE gebruikers.id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);
            $gebruiker = $stmt->fetch();

            return $gebruiker['teamID'];
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }
}
