<?php
require('./vendor/autoload.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use App\Models\Auth;
use App\Models\Gebruikers;

$Auth = new Auth();
$Auth->checkInlog();

if (!$Auth->checkIfDocent()) {
    $Auth->displayError("Je hebt geen toegang tot deze pagina.", "dashboard.php");
}

$Gebruikers = new Gebruikers($Auth);

if (isset($_POST['importeren'])) {
    $Gebruikers->import();
}

if (isset($_POST['exporteren'])) {
    $Gebruikers->export();
}

if (isset($_POST['toevoegen'])) {
    $Gebruikers->toevoegen($_POST['voornaam'], $_POST['achternaam'], $_POST['studentennummer'], $_POST['email'], $_POST['wachtwoord'], $_POST['permissies']);
}

if (isset($_POST['bewerken'])) {
    $Gebruikers->wijzigen($_POST['id'], $_POST['voornaam'], $_POST['achternaam'], $_POST['studentennummer'], $_POST['email'], $_POST['permissies'], $_POST['wachtwoord']);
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

    <title>Gebruikers - RetroSprint</title>
</head>

<body>
    <?= $Auth->renderNav(); ?>

    <?php if ($Auth->checkIfDocent()): ?>
        <div class="modal fade" id="gebruikers-toevoegen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="gebruikers-toevoegenLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="gebruikers-toevoegenLabel">Gebruikers importeren</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body font-regular">
                        <form action="" method="POST" class="needs-validation" id="form-<?= htmlspecialchars($gebruiker['id']) ?>" enctype="multipart/form-data"
                            novalidate>
                            <?= $Auth->genereerTokenInput() ?>
                            <?= $Auth->renderError() ?>

                            <p>Gebruikers kunnen via een Excel bestand worden geïmporteerd. U kan hier het <a
                                    href="assets/sjabloon.xlsx" download>sjabloon</a> downloaden.</p>

                            <div class="mb-3">
                                <input name="bestand" class="form-control" type="file"
                                    accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                        <button type="submit" name="importeren" class="btn btn-primary">
                            <span id="buttonText">Importeren</span>
                            <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status"
                                aria-hidden="true"></span>
                        </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($Auth->checkIfDocent()): ?>
        <div class="modal fade" id="gebruiker-toevoegen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="gebruiker-toevoegenLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="gebruikers-toevoegenLabel">Gebruiker toevoegen</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body font-regular">
                        <form action="" method="POST" class="needs-validation" id="form" enctype="multipart/form-data"
                            novalidate>
                            <?= $Auth->genereerTokenInput() ?>
                            <?= $Auth->renderError() ?>

                            <div class="mb-3">
                                <label for="voornaam" class="form-label">Voornaam</label>
                                <input name="voornaam" class="form-control" type="text" required>
                            </div>

                            <div class="mb-3">
                                <label for="achternaam" class="form-label">Achternaam</label>
                                <input name="achternaam" class="form-control" type="text" required>
                            </div>

                            <div class="mb-3">
                                <label for="studentennummer" class="form-label">Studentennummer</label>
                                <input name="studentennummer" class="form-control" type="text" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">E-mailadres</label>
                                <input name="email" class="form-control" type="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="wachtwoord" class="form-label">Wachtwoord</label>
                                <input name="wachtwoord" class="form-control" type="password" required>
                            </div>

                            <div class="mb-3">
                                <label for="permissies" class="form-label">Rol</label>
                                <select name="permissies" class="form-select" required>
                                    <option value="student">Student</option>
                                    <option value="docent">Docent</option>
                                </select>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                        <button type="submit" name="toevoegen" class="btn btn-primary">
                            <span id="buttonText">Toevoegen</span>
                            <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status"
                                aria-hidden="true"></span>
                        </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($Auth->checkIfDocent()): ?>
        <?php foreach ($Gebruikers->fetchAll() as $gebruiker): ?>
            <div class="modal fade" id="gebruiker-gegevens-bewerken-<?= htmlspecialchars($gebruiker['id']) ?>"
                data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="gebruiker-account-bewerkenLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="gebruikers-toevoegenLabel">
                                <?= htmlspecialchars($gebruiker['voornaam']) ?>
                                <?= htmlspecialchars($gebruiker['achternaam']) ?></h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body font-regular">
                            <form action="" method="POST" class="needs-validation" id="form" enctype="multipart/form-data"
                                novalidate>
                                <?= $Auth->genereerTokenInput() ?>
                                <?= $Auth->renderError() ?>

                                <div class="mb-3">
                                    <label for="voornaam" class="form-label">Voornaam</label>
                                    <input name="voornaam" class="form-control" type="text"
                                        value="<?= htmlspecialchars($gebruiker['voornaam']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="achternaam" class="form-label">Achternaam</label>
                                    <input name="achternaam" class="form-control" type="text"
                                        value="<?= htmlspecialchars($gebruiker['achternaam']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="studentennummer" class="form-label">Studentennummer</label>
                                    <input name="studentennummer" class="form-control" type="text"
                                        value="<?= htmlspecialchars($gebruiker['studentennummer']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mailadres</label>
                                    <input name="email" class="form-control" type="email"
                                        value="<?= htmlspecialchars($gebruiker['emailadres']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="wachtwoord" class="form-label">Wachtwoord</label>
                                    <input name="wachtwoord" class="form-control" type="password" required>
                                    <p class="text-muted">Voer dit veld alleen in als u het wachtwoord wilt wijzigen.</p>
                                </div>

                                <div class="mb-3">
                                    <label for="permissies" class="form-label">Rol</label>
                                    <select name="permissies" class="form-select" required>
                                        <option value="student" <?= $gebruiker['permissies'] == 'student' ? 'selected' : '' ?>>
                                            Student</option>
                                        <option value="docent" <?= $gebruiker['permissies'] == 'docent' ? 'selected' : '' ?>>Docent
                                        </option>
                                    </select>
                                </div>

                                <input type="hidden" name="id" value="<?= htmlspecialchars($gebruiker['id']) ?>">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                            <button type="submit" name="bewerken" class="btn btn-primary">
                                <span id="buttonText">Bewerken</span>
                                <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status"
                                    aria-hidden="true"></span>
                            </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <main class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text text-decoration-none">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Gebruikers</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="text-black">Gebruikers</h1>
                <div class="d-flex">
                    <a href="gebruikers.php" class="btn btn-primary me-2" data-bs-toggle="modal"
                        data-bs-target="#gebruikers-toevoegen">Gebruikers importeren</a>
                    <form action="" method="POST" class="d-inline">
                        <button type="submit" name="exporteren" class="btn btn-primary me-2">Gebruikers
                            exporteren</button>
                    </form>
                    <a href="gebruikers.php" class="btn btn-secondary" data-bs-toggle="modal"
                        data-bs-target="#gebruiker-toevoegen">Gebruiker toevoegen</a>
                </div>
            </div>

            <?= $Auth->renderSucces(); ?>

            <?php if (empty($Gebruikers->fetchAll())): ?>
                <div class="p-3 border border-secondary-subtle bg-light">Er zijn geen gebruikers gevonden.</div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Naam</th>
                            <th scope="col">Studentennummer</th>
                            <th scope="col">Rol</th>
                            <th scope="col">Actie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Gebruikers->fetchAll() as $gebruiker): ?>
                            <tr>
                                <td width="60%"><?= $gebruiker['voornaam'] ?>         <?= htmlspecialchars($gebruiker['achternaam']) ?>
                                </td>
                                <td><?= ($gebruiker['studentennummer']) ?></td>




                                <?php if ($gebruiker['permissies'] == 'student'): ?>
                                    <td>Student</td>
                                <?php elseif ($gebruiker['permissies'] == 'docent'): ?>
                                    <td>Docent</td>
                                <?php endif; ?>
                                <td width="7%">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a data-bs-toggle="modal"
                                            data-bs-target="#gebruiker-gegevens-bewerken-<?= htmlspecialchars($gebruiker['id']) ?>"
                                            class="text text-decoration-none me-2" style="cursor: pointer;">
                                            Bewerken
                                        </a>
                                        <div class="vr me-2"></div>
                                        <a href="gebruiker.php?id=<?= htmlspecialchars($gebruiker['id']) ?>"
                                            class="text text-decoration-none">
                                            Bekijken
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>