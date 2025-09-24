<?php

namespace App\Models;

use App\Models\Conn;
use PDOException;

class Vragen extends Beveiliging
{
    private $conn;

    public function __construct()
    {
        $this->conn = new Conn();
        $this->genereerToken();
    }

    public function fetchAll()
    {
        try {
            $query = "SELECT * FROM retrospective_vragen ORDER BY id ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            $vragen = $stmt->fetchAll();
            return $vragen;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function toevoegen(string $vraag, int $is_tekst)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $vraag = htmlspecialchars($vraag);

        try {
            $query = "INSERT INTO retrospective_vragen (vraag, is_tekst) 
                      VALUES (:vraag, :is_tekst)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":vraag", $vraag);
            $stmt->bindParam(":is_tekst", $is_tekst, \PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }

        $_SESSION['succes'] = 'De vraag is succesvol toegevoegd.';
        header('Location: vragen.php');
        exit;
    }

    public function bewerken(int $id, string $vraag, int $is_tekst)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $vraag = htmlspecialchars($vraag);

        try {
            $query = "UPDATE retrospective_vragen 
                      SET vraag = :vraag, is_tekst = :is_tekst 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":vraag", $vraag);
            $stmt->bindParam(":is_tekst", $is_tekst, \PDO::PARAM_INT);
            $stmt->bindParam(":id", $id, \PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }

        $_SESSION['succes'] = 'De vraag is succesvol bewerkt.';
        header('Location: vragen.php');
        exit;
    }

    public function verwijderen(int $id)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        try {
            $query = "DELETE FROM retrospective_vragen WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id, \PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }

        $_SESSION['succes'] = 'De vraag is succesvol verwijderd.';
        header('Location: vragen.php');
        exit;
    }
}
