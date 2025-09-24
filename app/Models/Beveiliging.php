<?php

namespace App\Models;

use Dotenv\Dotenv;

require __DIR__ . '/../../vendor/autoload.php';

class Beveiliging 
{
    private $token;

    // ================================
    // CRSF token
    // ================================
    public function genereerToken()
    {
        if (!isset($_SESSION['token'])) {
            $this->token = bin2hex(random_bytes(32));
            $_SESSION['token'] = $this->token;
        } else {
            $this->token = $_SESSION['token'];
        }
    }

    public function genereerTokenInput()
    {
        $this->token = $_SESSION['token'] ?? '';
        return '<input type="hidden" name="token" value="' . htmlspecialchars($this->token, ENT_QUOTES, 'UTF-8') . '">';
    }

    public function controleerToken(string $token)
    {
        return isset($_SESSION['token']) && hash_equals($_SESSION['token'], $token);
    }

    // ================================
    // Auth
    // ================================
    public function checkInlog()
    {
        if (!isset($_SESSION['gebruiker']) || empty($_SESSION['gebruiker'])) {
            header('Location: ./');
            exit;
        }
    }    

    // ================================
    // Error handling
    // ================================
    public function logError(string $error, ?string $locatie = null)
    {
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
        $dotenv->load();
        $enviroment = $_ENV['APP_ENV'];

        switch($enviroment) 
        {
            case 'dev':
                throw new \Exception($error);
                break;
            case 'prod':
                $_SESSION['error'] = 'Er is een fout opgetreden, probeer later overnieuw.';
                // Log error in logs/error.log
                error_log($error . "\n", 3, __DIR__ . '/logs/error.log');
                header('Location: ' . $locatie);
                break;
        }
    }

    public function displayError(string $bericht, ?string $locatie = null)
    {
        $_SESSION['error'] = $bericht;

        if($locatie === null) {
            $locatie = $_SERVER['HTTP_REFERER'];
        }

        header('Location: ' . $locatie);
        exit;
    }

    public function renderError()
    {
        if(isset($_SESSION['error'])) {
            echo '<div class="melding card p-2 bg-danger border-0 text-white mb-3" role="alert">
                <p class="card-text">' . $_SESSION['error'] . '</p>
            </div>';
            unset($_SESSION['error']);
        }
    }

    public function renderSucces()
    {
        if(isset($_SESSION['succes'])) {
            echo '<div class="melding card p-2 bg-success border-0 text-white mb-3" role="alert">
                <p class="card-text">' . $_SESSION['succes'] . '</p>
            </div>';
            unset($_SESSION['succes']);
        }
    }

    public function getPeriode()
    {
        $currentMonth = date('n');
        return ($currentMonth >= 8) ? ceil(($currentMonth - 7) / 3) : ceil(($currentMonth + 5) / 3);
    }
}
