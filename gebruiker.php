<?php
require('./vendor/autoload.php');

use App\Models\Account;
use App\Models\Auth;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$Account = new Account();
$Auth = new Auth();

if (isset($_POST['bewerken'])) {
    $Account->update($_POST['huidige_wachtwoord'], $_POST['nieuw_wachtwoord'], $_POST['herhaal_wachtwoord']);
}

$Auth->checkInlog();
$gegevens = $Account->fetchGegevens();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="assets/css/main.css">
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/bootstrap-icons.css">
        <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


        <title>Account - RetroSprint</title>
    </head>

    <body>
        <?= $Auth->renderNav(); ?>
        <main class="py-5" id="AccountPageBody">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php" class="text text-decoration-none">bewerken</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Account</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="text-black"><?= htmlspecialchars($gegevens['voornaam']) . ' ' . htmlspecialchars($gegevens['achternaam'])?></h1>
                </div>
                <form action="" method="POST" class="needs-validation" id="form" novalidate>
                    <?= $Auth->renderError() ?>
                    <?= $Auth->renderSucces() ?>
                    <?= $Auth->genereerTokenInput() ?>
                    <div class="row mb-3 justify-content-center">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Naam</label>
                            <input id="name" type="text" name="name" class="form-control" placeholder="John" value="<?= htmlspecialchars($gegevens['voornaam']) . ' ' . htmlspecialchars($gegevens['achternaam'])?>" >
                        </div>
                            <div class="col-md-6">
                            <label for="achternaam" class="form-label">achternaam</label>
                            <input id="achternaam" type="text" name="achternaam" class="form-control" placeholder="Doe" value="<?= htmlspecialchars($gegevens['achternaam']) . ' ' . htmlspecialchars($gegevens['achternaam'])?>">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" type="email" name="email" class="form-control" placeholder="JohnDoe@gmail.com" value="<?= htmlspecialchars($gegevens['emailadres']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="studentennummer" class="form-label">studentennummer</label>
                            <input id="studentennummer" type="text" name="studentennummer" class="form-control" placeholder="12345" value="<?= htmlspecialchars($gegevens['studentennummer']) ?>">
                        </div>
                    </div>
                    <div class="row mb-3 justify-content-center">
                        <div class="col-md-12">
                            <label for="permissies" class="form-label">permissies</label>
                            <input id="permissies" type="text" name="permissies" class="form-control" placeholder="student" value="<?= htmlspecialchars($gegevens['permissies']) ?>">
                        </div>
                        </div>

                       </div>
                       <div class="flexbox"> 

                        <div class="col-md-10 text-end">

                            <button type="submit" name="bewerken" class="btn btn-primary">Bewerken</button>
                    
                            <a href="gebruikers.php" class="btn btn-primary">Terug</a>
                            
                        </div>
                        
                        </div>
                </form>
            </div>
        </main>
    </body>