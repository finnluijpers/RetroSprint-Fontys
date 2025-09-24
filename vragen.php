<?php
require('./vendor/autoload.php');

use App\Models\Auth;
use App\Models\Vragen;

$Auth = new Auth();
$Auth->checkInlog();

$Vragen = new Vragen();

if (!$Auth->checkIfDocent()) {
    $Auth->displayError("Je hebt geen toegang tot deze pagina.", "dashboard.php");
}

if (isset($_POST['toevoegen'])) {
    $is_tekst = isset($_POST['is_tekst']) ? 1 : 0;
    $Vragen->toevoegen($_POST['vraag'], $is_tekst);
}

if (isset($_POST['bewerken'])) {
    $Vragen->bewerken($_POST['id'], $_POST['vraag']);
}

if (isset($_POST['verwijderen'])) {
    $Vragen->verwijderen($_POST['id']);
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

    <title>Vragen - RetroSprint</title>
</head>

<body>
    <?= $Auth->renderNav(); ?>

    <div class="modal fade" id="vraag-toevoegen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="vraag-toevoegenLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="vraag-toevoegenLabel">Vraag toevoegen</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST" class="needs-validation" id="form" novalidate>
                        <?= $Auth->genereerTokenInput() ?>
                        <?= $Auth->renderError() ?>

                        <div class="mb-3">
                            <label for="vraag" class="form-label">Vraag <span class="text-danger">*</span></label>
                            <input type="text" name="vraag" class="form-control bg-transparent shadow-none" id="vraag"
                                placeholder="Bijv. sfeer in de groep" required>
                            <label for="is_tekst" class="form-label mt-3">Open vraag</label>
                            <input type="checkbox" id="is_tekst" name="is_tekst" value="is_tekst">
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

    <main class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text text-decoration-none">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Vragen</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="text-black">Vragen</h1>
                <a href="vragen.php" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#vraag-toevoegen">Vraag toevoegen</a>
            </div>

            <?= $Auth->renderSucces(); ?>
            <?= $Auth->renderError() ?>

            <?php if (empty($Vragen->fetchAll())): ?>
                <div class="p-3 border border-secondary-subtle bg-light">Er zijn geen vragen gevonden.</div>
            <?php else: ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">Vraag</th>
                            <th scope="col">Actie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Vragen->fetchAll() as $vraag): ?>
                            <div class="modal fade" id="vraag-bewerken-<?= htmlspecialchars($vraag['id']) ?>"
                                data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                                aria-labelledby="vraag-toevoegenLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="vraag-toevoegenLabel">Vraag bewerken</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="" method="POST" class="needs-validation" id="form" novalidate>
                                                <?= $Auth->genereerTokenInput() ?>
                                                <?= $Auth->renderError() ?>

                                                <input type="hidden" name="id" value="<?= htmlspecialchars($vraag['id']) ?>">

                                                <div class="mb-3">
                                                    <label for="vraag" class="form-label">Vraag <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="vraag"
                                                        class="form-control bg-transparent shadow-none" id="vraag"
                                                        placeholder="Bijv. sfeer in de groep"
                                                        value="<?= htmlspecialchars($vraag['vraag']) ?>" required>
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Annuleren</button>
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

                            <tr>
                                <td><?= htmlspecialchars($vraag['vraag']) ?></td>
                                <td width="17%">
                                    <a data-bs-toggle="modal"
                                        data-bs-target="#vraag-bewerken-<?= htmlspecialchars($vraag['id']) ?>"
                                        class="text text-decoration-none me-2" style="cursor: pointer;">
                                        Bewerken
                                    </a>
                                    <div class="vr me-2"></div>
                                    <form class="d-inline" action="" method="POST">
                                        <?= $Auth->genereerTokenInput() ?>
                                        <input type="hidden" name="id" value="<?= $vraag['id'] ?>">
                                        <button type="submit" name="verwijderen"
                                            class="border-0 outline-0 fw-normal text text-decoration-none bg-transparent"
                                            style="color: #088395; cursor: pointer;">
                                            Verwijderen
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/validatie.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>