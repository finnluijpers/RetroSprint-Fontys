<?php
require('./vendor/autoload.php');

use App\Models\Auth;
use App\Models\Teams;

$Auth = new Auth();
$Teams = new Teams($Auth);
$Auth->checkInlog();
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

    <title>Team - RetroSprint</title>
</head>

<body>
    <?= $Auth->renderNav(); ?>

    <main class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Team</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="text-black">Team</h1>
            </div>

            <?php if (empty($Teams->fetchTeam())): ?>
                <div class="p-3 border border-secondary-subtle bg-light">Er zijn geen teams gevonden.</div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Naam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Teams->fetchTeam() as $teams): ?>
                            <tr>
                                <td><?= htmlspecialchars($teams['voornaam']) ." ". htmlspecialchars($teams['achternaam']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>