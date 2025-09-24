<?php
require('./vendor/autoload.php');

use App\Models\Auth;
$Auth = new Auth();

$Auth->checkInlog();
$gebruiker = $Auth->fetchGebruiker();

date_default_timezone_set('Europe/Amsterdam');
$uur = date('H');
if ($uur >= 6 && $uur < 12) {
        $groet = "Goedemorgen";
    } elseif ($uur >= 12 && $uur < 18) {
        $groet = "Goedemiddag";
    } elseif ($uur >= 18 && $uur <= 23) {
        $groet = "Goedenavond";
    } else {
        $groet = "Goedenacht";
}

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

    <title>Dashboard - RetroSprint</title>
</head>

<body>
    <?= $Auth->renderNav(); ?>

    <main class="py-5">
        <div class="container">
            <?= $Auth->renderError() ?>

            <h1 class="text-black">
                <?= $groet ?>, <?= htmlspecialchars($gebruiker['voornaam']) ?> <?= htmlspecialchars($gebruiker['achternaam']) ?>.
            </h1>
            
            <p class="text-muted">Welkom terug op RetroSprint.</p>
            <div class="row">
                <div class="col">
                    <div class="card p-3 border rounded-0 border-light-subtle">
                        <p class="text-uppercase fw-bold">Acties</p>
                        <!-- Linkjes hier -->
                    </div>
                </div>
                <div class="col">
                    <div class="card p-3 border border-light-subtle">
                        <p class="text-uppercase fw-bold">Retrospectives</p>
                        <!-- Open retrospectives bovenaan -->
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>