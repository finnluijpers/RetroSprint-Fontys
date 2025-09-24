<?php
require('./vendor/autoload.php');

use App\Models\Auth;

$Inloggen = new Auth();

if(isset($_POST['inloggen'])){
    $Inloggen->inloggen($_POST['email'], $_POST['wachtwoord']);
}   
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">

    <title>RetroSprint</title>
</head>

<body>

    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="card p-3 rounded-3" style="width: 375px;">
            <div class="card-body">
                <img src="assets/img/logo.png" width="275" alt="Logo" class="logo mb-3">
                <form action="" method="POST" class="needs-validation" id="form" novalidate>
                    <?= $Inloggen->genereerTokenInput() ?>
                    <?= $Inloggen->renderError() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mailadres</label>
                        <input type="email" name="email" class="form-control bg-transparent shadow-none" id="email" placeholder="E-mailadres" required>
                    </div>
                    <div class="mb-3">
                        <label for="wachtwoord" class="form-label">Wachtwoord</label>
                        <input type="password" name="wachtwoord" class="form-control bg-transparent shadow-none" id="wachtwoord" placeholder="Wachtwoord" required>
                    </div>
                    <button type="submit" name="inloggen" class="btn btn-primary w-100 mt-3">
                        <span id="buttonText">Inloggen</span>
                        <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    </button>
                    <div class="mt-3 text-center">
                        <a href="wachtwoord-vergeten.php" class="link text-decoration-none">Wachtwoord vergeten?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/validatie.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>