<?php

namespace App\Models;

use App\Models\Conn;
use PDOException;

class Retrospectives extends Beveiliging
{
    private $conn;
    private $auth;

    public function __construct()
    {
        $this->conn = new Conn();
        $this->auth = new Auth();
        $this->genereerToken();
    }

    public function fetchAll(?string $sorting = null, ?int $limit = null)
    {
        $sorting = in_array($sorting, ['asc', 'desc']) ? $sorting : 'desc';

        $query = "SELECT retrospectives.*, gebruikers.voornaam, gebruikers.achternaam 
                  FROM retrospectives 
                  JOIN gebruikers ON retrospectives.aangemaaktDoor = gebruikers.id";
        $data = [];

        if (!$this->auth->checkIfDocent()) {
            $query .= " WHERE retrospectives.status = :status";
            $data['status'] = 'actief';
        }

        $query .= " ORDER BY retrospectives.id " . strtoupper($sorting);

        if ($limit !== null) {
            $query .= " LIMIT :limit";
            $data['limit'] = $limit;
        }

        try {
            $stmt = $this->conn->prepare($query);

            foreach ($data as $key => $value) {
                $type = ($key === 'limit') ? \PDO::PARAM_INT : \PDO::PARAM_STR;
                $stmt->bindValue(':' . $key, $value, $type);
            }

            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
            return [];
        }
    }

    public function fetchRetrospective(int $id)
    {
        if (!is_numeric($id) || empty($id)) {
            $_SESSION['error'] = 'Retrospective bestaat niet.';
            header('Location: dashboard.php');
            exit;
        }

        $data = [
            'retrospectiveID' => $id
        ];

        try {
            $query = "SELECT * FROM retrospectives WHERE id = :retrospectiveID";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $retrospective = $stmt->fetch();

            if (!$retrospective) {
                return false;
            }

            return $retrospective;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function fetchRetrospectiveData(int $id, int $gebruikersID)
    {
        if (!is_numeric($id) || empty($id)) {
            header('Location: dashboard.php');
        }

        $data = [
            'retrospectiveID' => $id,
            'gebruikerID' => $gebruikersID
        ];

        try {
            $query = "SELECT * FROM retrospectives_data WHERE retrospectiveID = :retrospectiveID AND gebruikerID = :gebruikerID";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $retrospective = $stmt->fetch();

            if (!$retrospective) {
                return false;
            }

            return $retrospective;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function fetchStatus(int $id)
    {
        $data = [
            'retrospectiveID' => $id,
            'gebruikerID' => $this->auth->fetchGebruiker()['id']
        ];

        try {
            $query = "SELECT status FROM retrospectives_data WHERE retrospectiveID = :retrospectiveID AND gebruikerID = :gebruikerID";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $retrospectiveData = $stmt->fetchAll();

            if (!$retrospectiveData) {
                return false;
            }

            return $retrospectiveData;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function fetchCustomVragen()
    {
        $query = "SELECT * FROM retrospective_vragen";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll();
    }

    public function fetchTeamID()
    {
        try {
            $query = "SELECT teamID FROM teams WHERE gebruikerID = :gebruikerID ORDER BY toegevoegd_op DESC LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':gebruikerID', $this->auth->fetchGebruiker()['id'], \PDO::PARAM_INT);
            $stmt->execute();

            $teamID = $stmt->fetchColumn();
            return $teamID;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function toevoegen(string $naam, ?string $deadline = null)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $naam = htmlspecialchars($naam);
        $deadline = htmlspecialchars($deadline);

        $data = [
            'naam' => $naam,
            'deadline' => $deadline ? date('Y-m-d H:i:s', strtotime($deadline)) : null,
            'status' => 'actief',
            'aangemaaktDoor' => $this->auth->fetchGebruiker()['id']
        ];

        try {
            $query = "INSERT INTO retrospectives (naam, deadline, status, aangemaaktDoor) VALUES (:naam, :deadline, :status, :aangemaaktDoor)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $_SESSION['succes'] = 'De retrospective is succesvol toegevoegd.';
            header('Location: retrospectives.php');
            exit;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function archiveren(string $id)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $id = htmlspecialchars($id);

        $data = [
            'id' => $id
        ];

        try {
            $query = "UPDATE retrospectives SET status = 'Gearchiveerd' WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $_SESSION['succes'] = 'De retrospective is succesvol gearchiveerd.';
            header('Location: retrospectives.php');
            exit;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function onarchiveren(string $id)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $id = htmlspecialchars($id);

        $data = [
            'id' => $id
        ];

        try {
            $query = "UPDATE retrospectives SET status = 'Actief' WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $_SESSION['succes'] = 'De retrospective is succesvol geonarchiveerd.';
            header('Location: retrospectives.php');
            exit;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function invullen(int $id, array $beoordeling)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $beoordeling_json = json_encode($beoordeling);

        $data = [
            'retrospectiveID' => $id,
            'gebruikerID' => $this->auth->fetchGebruiker()['id'],
            'teamID' => $this->fetchTeamID(),
            'beoordeling' => $beoordeling_json
        ];

        try {
            $query = "INSERT INTO retrospectives_data (retrospectiveID, gebruikerID, teamID, beoordeling) VALUES (:retrospectiveID, :gebruikerID, :teamID, :beoordeling)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $_SESSION['succes'] = 'De retrospective is succesvol ingevuld.';
            header('Location: retrospective.php?id=' . $id . '');
            exit;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function bewerken(int $id, string $naam, ?string $deadline = null)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $naam = htmlspecialchars($naam);
        $deadline = htmlspecialchars($deadline) ?? null;

        $data = [
            'id' => $id,
            'naam' => $naam,
            'deadline' => $deadline
        ];

        try {
            $query = "UPDATE retrospectives SET naam = :naam, deadline = :deadline WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $_SESSION['succes'] = 'De retrospective is succesvol bewerkt.';
            header('Location: retrospective.php?id=' . $id . '');
            exit;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function verwijderen(int $id)
    {
        if ($this->controleerToken($_POST['token']) === false) {
            $this->logError("Ongeldige token");
        }

        $data = [
            'id' => $id
        ];

        try {
            $query = "DELETE FROM retrospectives WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($data);

            $_SESSION['succes'] = 'De retrospective is succesvol verwijderd.';
            header('Location: retrospectives.php');
            exit;
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }
}
