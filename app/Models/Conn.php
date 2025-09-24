<?php
namespace App\Models;

use PDO;
use PDOException;
use Dotenv\Dotenv;
use App\Models\Beveiliging;

require __DIR__ . '/../../vendor/autoload.php';

class Conn extends PDO
{
    public function __construct()
    {
        // Start sessie als dat nog niet is gedaan
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Laad .env bestand
        if (file_exists("/../../../.env"))
        {
            $dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
        }
        else 
        {
            $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
        }
        $dotenv->load();

        $host = $_ENV['DB_HOST'];
        $dbname = $_ENV['DB_NAME'];
        $user = $_ENV['DB_USER'];
        $pass = $_ENV['DB_PASS'];
        try {
            parent::__construct("mysql:host=$host;dbname=$dbname", $user, $pass);
            $this->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) { 
            $beveiliging = new Beveiliging();
            $beveiliging->LogError($e->getMessage());
        }
    }
}