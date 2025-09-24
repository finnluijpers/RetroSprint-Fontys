<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require('./vendor/autoload.php');

use App\Models\Auth;
use App\Models\Teams;
use App\Models\Gebruikers;

$Auth = new Auth();
$Teams = new Teams($Auth);
$Gebruikers = new Gebruikers($Auth);

$Auth->checkInlog();

if (!$Auth->checkIfDocent()) {
    $Auth->displayError("Je hebt geen toegang tot deze pagina.", "dashboard.php");
}

if (isset($_POST['toevoegen'])) {
    $Teams->toevoegen($_POST['teamlid1'], $_POST['teamlid2'], $_POST['extra-teamlid'] ?? []);
}

if (isset($_POST['importeren'])) {
    $Teams->import();
}

if (isset($_POST['exporteren'])) {
    $Teams->export();
}

if (isset($_POST['bewerken'])) {
    $Teams->bewerken($_POST['id'], $_POST['teamlid1'], $_POST['teamlid2'], $_POST['extra-teamlid'] ?? []);
    exit;
}

if (isset($_POST['verwijderen'])) {
    $Teams->verwijderen($_POST['id']);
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

    <title>Retrospectives - RetroSprint</title>
</head>

<body>
    <?= $Auth->renderNav(); ?>

    <?php if ($Auth->checkIfDocent()): ?>
        <div class="modal fade" id="team-toevoegen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="gebruiker-toevoegenLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="teams-toevoegenLabel">Team toevoegen</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body font-regular">
                        <form action="" method="POST" class="needs-validation" id="form" novalidate>
                            <?= $Auth->genereerTokenInput() ?>
                            <?= $Auth->renderError() ?>

                            <div class="mb-3">
                                <label for="teamlid1" class="form-label">Teamlid 1</label>
                                <select id="teamlid1" name="teamlid1" class="form-select" required>
                                    <?php foreach ($Gebruikers->fetchAll() as $gebruiker): ?>
                                        <option value="<?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>">
                                            <?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="teamlid2" class="form-label">Teamlid 2</label>
                                <select id="teamlid2" name="teamlid2" class="form-select" required>
                                    <?php foreach ($Gebruikers->fetchAll() as $gebruiker): ?>
                                        <option value="<?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>">
                                            <?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <div id="extra-teamleden"></div>
                                <button type="button" class="btn btn-success rounded-pill px-3" id="add-teamlid">Teamlid toevoegen</button>
                            </div>

                            <script>
                                document.getElementById('add-teamlid').addEventListener('click', function() {
                                    var extraTeamleden = document.getElementById('extra-teamleden');
                                    var newTeamlid = document.createElement('div');
                                    newTeamlid.classList.add('mb-3');
                                    newTeamlid.innerHTML = `
                                        <label class="form-label">Extra Teamlid</label>
                                        <select name="extra-teamlid[]" class="form-select" required>
                                            <?php foreach ($Gebruikers->fetchAll() as $gebruiker): ?>
                                                <option value="<?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>">
                                                    <?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    `;
                                    extraTeamleden.appendChild(newTeamlid);
                                });
                            </script>

                            <div id="extra-teamleden"></div>
                            <button class="btn btn-danger rounded-pill px-3" type="button" id="remove-teamlid">Teamlid verwijderen</button>

                            <script>
                                document.getElementById('remove-teamlid').addEventListener('click', function() {
                                    var extraTeamleden = document.getElementById('extra-teamleden');
                                    if (extraTeamleden.lastElementChild) {
                                        extraTeamleden.removeChild(extraTeamleden.lastElementChild);
                                    }
                                });
                            </script>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                        <button type="submit" name="toevoegen" class="btn btn-primary">
                            <span id="buttonText">Toevoegen</span>
                            <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($Auth->checkIfDocent()): ?>
        <div class="modal fade" id="teams-toevoegen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="teams-toevoegenLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="teams-toevoegenLabel">Teams importeren</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body font-regular">
                        <form action="" method="POST" class="needs-validation" id="form" enctype="multipart/form-data" novalidate>
                            <?= $Auth->genereerTokenInput() ?>
                            <?= $Auth->renderError() ?>

                            <p>Teams kunnen via een Excel bestand worden geïmporteerd. U kan hier het <a href="assets/teams-sjabloon.xlsx" download>sjabloon</a> downloaden.</p>

                            <div class="mb-3">
                                <input name="bestand" class="form-control" type="file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                        <button type="submit" name="importeren" class="btn btn-primary">
                            <span id="buttonText">Importeren</span>
                            <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <main class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Teams</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="text-black">Teams</h1>
                <div class="d-flex">
                    <a href="teams.php" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#teams-toevoegen">Teams importeren</a>
                    <form action="" method="POST" class="d-inline">
                        <button type="submit" name="exporteren" class="btn btn-primary me-2">Teams exporteren</button>
                    </form>
                    <a href="teams.php" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#team-toevoegen">Team toevoegen</a>
                </div>
            </div>

            <?php
            $teams = $Teams->fetchAll();
            if (!empty($teams)):
                $teamLeden = [];
                foreach ($teams as $team) {
                    $teamID = htmlspecialchars($team['teamID']);
                    $voornaam = htmlspecialchars($team['voornaam']);
                    $achternaam = htmlspecialchars($team['achternaam']);
                    if (!isset($teamLeden[$teamID])) {
                        $teamLeden[$teamID] = [];
                    }
                    $teamLeden[$teamID][] = $voornaam . ' ' . $achternaam;
                }
            ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Team nummer</th>
                            <th>Leden</th>
                            <th>Toegevoegd op</th>
                            <th>Actie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teamLeden as $teamID => $Leden): ?>
                            <tr>
                                <td><?= $teamID ?></td>
                                <td><?= implode(', ', $Leden) ?></td>
                                <td><?= htmlspecialchars($team['toegevoegd_op']) ?></td>
                                <td width="7%">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a data-bs-toggle="modal" data-bs-target="#team-bewerken-<?= $teamID ?>" class="text text-decoration-none me-2" style="cursor: pointer;">
                                            Bewerken
                                        </a>
                                        <div class="vr me-2"></div>

                                        <form class="d-inline" action="" method="POST">
                                            <?= $Auth->genereerTokenInput() ?>
                                            <input type="hidden" name="id" value="<?= $teamID ?>">
                                            <button type="submit" name="verwijderen" onclick="return confirm('Weet u zeker dat u dit team wilt verwijderen?')" class="border-0 outline-0 fw-normal text text-decoration-none bg-transparent" style="color: #088395; cursor: pointer;">
                                                Verwijderen
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="team-bewerken-<?= $teamID ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="team-bewerkenLabel-<?= $teamID ?>" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="team-bewerkenLabel-<?= $teamID ?>">Team bewerken</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body font-regular">
                                            <form action="" method="POST" class="needs-validation" id="form" novalidate>
                                                <?= $Auth->genereerTokenInput() ?>
                                                <?= $Auth->renderError() ?>

                                                <input type="hidden" name="id" value="<?= $teamID ?>">

                                                <div class="mb-3">
                                                    <label for="teamlid1-<?= $teamID ?>" class="form-label">Teamlid 1</label>
                                                    <select id="teamlid1-<?= $teamID ?>" name="teamlid1" class="form-select" required>
                                                        <?php foreach ($Gebruikers->fetchAll() as $gebruiker): ?>
                                                            <option value="<?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>" <?= $Leden[0] == $gebruiker['voornaam'] . ' ' . $gebruiker['achternaam'] ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="teamlid2-<?= $teamID ?>" class="form-label">Teamlid 2</label>
                                                    <select id="teamlid2-<?= $teamID ?>" name="teamlid2" class="form-select" required>
                                                        <?php foreach ($Gebruikers->fetchAll() as $gebruiker): ?>
                                                            <option value="<?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>" <?= $Leden[1] == $gebruiker['voornaam'] . ' ' . $gebruiker['achternaam'] ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div id="extra-teamleden-<?= $teamID ?>">
                                                    <?php foreach (array_slice($Leden, 2) as $extraLid): ?>
                                                        <div class="mb-3">
                                                            <label class="form-label">Extra Teamlid</label>
                                                            <select name="extra-teamlid[]" class="form-select" required>
                                                                <?php foreach ($Gebruikers->fetchAll() as $gebruiker): ?>
                                                                    <option value="<?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>" <?= $extraLid == $gebruiker['voornaam'] . ' ' . $gebruiker['achternaam'] ? 'selected' : '' ?>>
                                                                        <?= htmlspecialchars($gebruiker['voornaam'] . ' ' . $gebruiker['achternaam']) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                                            <button type="submit" name="bewerken" class="btn btn-primary">
                                                <span id="buttonText">Bewerken</span>
                                                <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                            </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="p-3 border border-secondary-subtle bg-light">Er zijn geen teams gevonden.</div>
            <?php endif; ?>
        </div>
    </main>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
