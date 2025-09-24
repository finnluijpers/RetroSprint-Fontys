<?php

namespace App\Models;

use App\Models\Conn;
use PDOException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as Reader;

class Teams extends Beveiliging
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

        $query = "SELECT DISTINCT teamID, toegevoegd_op, gebruikers.id, gebruikers.voornaam, gebruikers.achternaam 
                FROM `teams` 
                JOIN gebruikers ON teams.gebruikerID = gebruikers.id";
        $data = [];

        $query .= " ORDER BY gebruikers.id " . strtoupper($sorting);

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


    public function fetchTeam(?int $team = null)
    {
        $query = "SELECT teams.gebruikerID, gebruikers.voornaam, gebruikers.achternaam FROM gebruikers LEFT JOIN teams ON teams.gebruikerID = gebruikers.id";


        if (empty($team)) {
            $teamId = $this->auth->fetchGebruikerTeamId();
        } else {
            $teamId = $team;
        }

        $query .= " WHERE teams.teamID = :team_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':team_id', $teamId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function toevoegen(string $teamlid1, string $teamlid2, ?array $extra_teamleden = null, ?string $teamID = null)
    {
        $teamleden = [$teamlid1, $teamlid2];

        if ($extra_teamleden !== null) {
            $teamleden = array_merge($teamleden, $extra_teamleden);
        }

        if ($teamID === null) {
            $teamID = uniqid();
        }

        $query = "INSERT INTO teams (teamID, gebruikerID) VALUES ";
        $values = [];
        $placeholders = [];

        foreach ($teamleden as $teamlid) {
            $teamlid = explode(' ', $teamlid);
            $voornaam = $teamlid[0];
            $achternaam = isset($teamlid[1]) ? $teamlid[1] : '';

            $checkQuery = "SELECT id FROM gebruikers WHERE voornaam = :voornaam AND achternaam = :achternaam";
            $stmt = $this->conn->prepare($checkQuery);
            $stmt->bindParam(':voornaam', $voornaam, \PDO::PARAM_STR);
            $stmt->bindParam(':achternaam', $achternaam, \PDO::PARAM_STR);
            $stmt->execute();
            $gebruiker = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($gebruiker) {
                $placeholders[] = "(?, ?)";
                $values = array_merge($values, [$teamID, $gebruiker['id']]);
            }
        }

        if (!empty($placeholders)) {
            $query .= implode(", ", $placeholders);

            try {
                $stmt = $this->conn->prepare($query);
                $stmt->execute($values);
                header('Location: teams.php'); 
                exit;
            } catch (PDOException $e) {
                $this->logError($e->getMessage());
            }
        }
    }

    public function bewerken(string $id, string $teamlid1, string $teamlid2, ?array $extra_teamleden = null)
    {
        $this->verwijderen($id);
        $this->toevoegen($teamlid1, $teamlid2, $extra_teamleden, $id);
    }

    public function verwijderen(string $id)
    {
        try {
            $query = "DELETE FROM teams WHERE teamID = :teamID";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':teamID', $id, \PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
        }
    }

    public function import()
    {
        $reader = new Reader();
        $spreadsheet = $reader->load($_FILES['bestand']['tmp_name']);
        $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
        // Ignore eerste row
        unset($sheetData[1]);

        $query = "INSERT INTO teams (teamID, gebruikerID) VALUES ";
        $values = [];
        $placeholders = [];

        foreach ($sheetData as $row) {
            if (count($row) <= 1) {
                $this->displayError("Het bestand bevat niet de juiste gegevens.", "teams.php");
            }

            $teamID = uniqid();
            $namen = $row['A'];
            $namen = explode(',', $namen);

            foreach ($namen as $naam) {
                $naam = trim($naam);
                $voornaam = explode(' ', $naam)[0];
                $achternaam = isset(explode(' ', $naam)[1]) ? explode(' ', $naam)[1] : '';

                $checkQuery = "SELECT id FROM gebruikers WHERE voornaam = :voornaam AND achternaam = :achternaam";
                $stmt = $this->conn->prepare($checkQuery);
                $stmt->bindParam(':voornaam', $voornaam, \PDO::PARAM_STR);
                $stmt->bindParam(':achternaam', $achternaam, \PDO::PARAM_STR);
                $stmt->execute();
                $gebruiker = $stmt->fetch(\PDO::FETCH_ASSOC);

                if ($gebruiker) {
                    $placeholders[] = "(?, ?)";
                    $values = array_merge($values, [$teamID, $gebruiker['id']]);
                }
            }
        }

        if (!empty($placeholders)) {
            $query .= implode(", ", $placeholders);

            try {
                $stmt = $this->conn->prepare($query);
                $stmt->execute($values);
            } catch (PDOException $e) {
                $this->logError($e->getMessage());
            }
        }
    }

    public function export()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Namen');

        $teams = $this->fetchAll();
        $uniqueTeams = array_unique(array_column($teams, 'teamID'));


        $row = 2;
        foreach ($uniqueTeams as $teamID) {
            $teamID = htmlspecialchars($teamID ?? '');

            $query = "SELECT DISTINCT voornaam, achternaam FROM gebruikers 
                      JOIN teams ON gebruikers.id = teams.gebruikerID 
                      WHERE teams.teamID = :teamID";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':teamID', $teamID, \PDO::PARAM_STR);
            $stmt->execute();
            $leden = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $ledenNamen = array_map(function ($lid) {
                return htmlspecialchars($lid['voornaam'] . ' ' . $lid['achternaam']);
            }, $leden);

            $sheet->setCellValue('A' . $row, implode(', ', $ledenNamen));

            $row++;
        }
        

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="teams.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}