<?php

namespace App\Models;

use App\Models\Conn;
use PDOException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as Reader;

class Gebruikers extends Beveiliging
{
    private $conn;

    public function __construct()
    {
        $this->conn = new Conn();
        $this->genereerToken();
    }

   public function fetchAll()
   {
   $query = "SELECT id, voornaam, achternaam, emailadres, studentennummer, permissies, status FROM gebruikers";
   $stmt = $this->conn->query($query);
   return $stmt->fetchAll();
   }

   public function fetchNaam(int $id)
   {
       $query = "SELECT DISTINCT voornaam, achternaam FROM gebruikers WHERE id = ?";
       $stmt = $this->conn->prepare($query);
       $stmt->execute([$id]);
       return $stmt->fetch();
   }

   public function toevoegen(
       string $voornaam,
       string $achternaam,
       string $studentennummer,
       string $email,
       string $wachtwoord,
       string $permissies,
       string $status = 'Actief' 
   ) {
       $voornaam = htmlspecialchars($voornaam);
       $achternaam = htmlspecialchars($achternaam);
       $studentennummer = htmlspecialchars($studentennummer);
       $email = htmlspecialchars($email);
       $wachtwoord = password_hash($wachtwoord, PASSWORD_DEFAULT);
       $permissies = htmlspecialchars($permissies);
       $status = htmlspecialchars($status);

       $query = "INSERT INTO gebruikers (voornaam, achternaam, studentennummer, emailadres, wachtwoord, permissies, status) VALUES (?, ?, ?, ?, ?, ?, ?)";

       try {
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$voornaam, $achternaam, $studentennummer, $email, $wachtwoord, $permissies, $status]);
        header('Location: gebruikers.php'); 
        exit;
    } catch (PDOException $e) {
        $this->logError($e->getMessage());
    }
}

   public function wijzigen(int $id, string $voornaam, string $achternaam, string $studentennummer, string $email, string $permissies, ?string $wachtwoord = null, string $status = 'Actief')
   {
       $voornaam = htmlspecialchars($voornaam);
       $achternaam = htmlspecialchars($achternaam);
       $studentennummer = htmlspecialchars($studentennummer);
       $email = htmlspecialchars($email);
       $permissies = htmlspecialchars($permissies);
       $status = htmlspecialchars($status);

       $query = "UPDATE gebruikers SET voornaam = ?, achternaam = ?, studentennummer = ?, emailadres = ?, permissies = ?, status = ?";
       $params = [$voornaam, $achternaam, $studentennummer, $email, $permissies, $status];

       if (!empty($wachtwoord)) {
           $wachtwoord = password_hash($wachtwoord, PASSWORD_DEFAULT);
           $query .= ", wachtwoord = ?";
           $params[] = $wachtwoord;
       }

       $query .= " WHERE id = ?";
       $params[] = $id;

       try {
           $stmt = $this->conn->prepare($query);
           $stmt->execute($params);

           $_SESSION['succes'] = 'De gegevens zijn succesvol bijgewerkt.';
           header('Location: gebruikers.php');
           exit;
       } catch (PDOException $e) {
           $this->logError($e->getMessage());
       }
   }

   public function import()
   {
       $reader = new Reader();
       $spreadsheet = $reader->load($_FILES['bestand']['tmp_name']);
       $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
       unset($sheetData[1]);

       $query = "INSERT INTO gebruikers (voornaam, achternaam, studentennummer, emailadres, wachtwoord, permissies, status) VALUES ";
       $values = [];
       $placeholders = [];

       foreach ($sheetData as $row) {
           if (count($row) <= 1) {
               $this->displayError("Het bestand bevat niet de juiste gegevens.", "gebruikers.php");
           }

           $voornaam = $row['A'];
           $achternaam = $row['B'];
           $studentennummer = $row['C'];
           $email = $row['D'];
           $wachtwoord = password_hash($row['E'], PASSWORD_DEFAULT);
           $permissies = $row['F'];
           $status = $row['G'] ?? 'Actief';

           $checkQuery = "SELECT COUNT(*) FROM gebruikers WHERE studentennummer = ? OR emailadres = ?";
           $stmt = $this->conn->prepare($checkQuery);
           $stmt->execute([$studentennummer, $email]);
           $count = $stmt->fetchColumn();

           if ($count == 0) {
               $placeholders[] = "(?, ?, ?, ?, ?, ?, ?)";
               $values = array_merge($values, [$voornaam, $achternaam, $studentennummer, $email, $wachtwoord, $permissies, $status]);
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
       $sheet->setCellValue('A1', 'Voornaam');
       $sheet->setCellValue('B1', 'Achternaam');
       $sheet->setCellValue('C1', 'Studentennummer');
       $sheet->setCellValue('D1', 'Emailadres');
       $sheet->setCellValue('E1', 'Wachtwoord');
       $sheet->setCellValue('F1', 'Permissies');
       $sheet->setCellValue('G1', 'Status');

       $query = "SELECT voornaam, achternaam, studentennummer, emailadres, wachtwoord, permissies, status FROM gebruikers";
       $stmt = $this->conn->query($query);
       $gebruikers = $stmt->fetchAll();

       $row = 2;
       foreach ($gebruikers as $gebruiker) {
           $sheet->setCellValue('A' . $row, $gebruiker['voornaam']);
           $sheet->setCellValue('B' . $row, $gebruiker['achternaam']);
           $sheet->setCellValue('C' . $row, $gebruiker['studentennummer']);
           $sheet->setCellValue('D' . $row, $gebruiker['emailadres']);
           $sheet->setCellValue('E' . $row, $gebruiker['wachtwoord']);
           $sheet->setCellValue('F' . $row, $gebruiker['permissies']);
           $sheet->setCellValue('G' . $row, $gebruiker['status']);
           $row++;
       }

       header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
       header('Content-Disposition: attachment;filename="gebruikers.xlsx"');
       header('Cache-Control: max-age=0');

       $writer = new Xlsx($spreadsheet);
       $writer->save('php://output');
       exit;
       }
}