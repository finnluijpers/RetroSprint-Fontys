<?php
require('./vendor/autoload.php');

use App\Models\Auth;
use App\Models\Retrospectives;

$Auth = new Auth();
$Retrospectives = new Retrospectives($Auth);

$Auth->checkInlog();

if (isset($_POST['toevoegen'])) {
    if ($Auth->checkIfDocent()) {
        $Retrospectives->toevoegen($_POST['naam'], $_POST['datum']);
    }
}

if (isset($_POST['archiveren'])) {
    if ($Auth->checkIfDocent()) {
        $Retrospectives->archiveren(base64_decode($_POST['input']));
    }
}

if (isset($_POST['onarchiveren'])) {
    if ($Auth->checkIfDocent()) {
        $Retrospectives->onarchiveren(base64_decode($_POST['input']));
    }
}

$current_time = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">

    <title>Retrospectives - RetroSprint</title>
</head>

<body>
    <?= $Auth->renderNav(); ?>

    <?php if ($Auth->checkIfDocent()): ?>
        <div class="modal fade" id="retrospective-toevoegen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="retrospective-toevoegenLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="retrospective-toevoegenLabel">Retrospective toevoegen</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="POST" class="needs-validation" id="form" novalidate>
                            <?= $Auth->genereerTokenInput() ?>
                            <?= $Auth->renderError() ?>

                            <div class="mb-3">
                                <label for="naam" class="form-label">Naam <span class="text-danger">*</span></label>
                                <input type="text" name="naam" class="form-control bg-transparent shadow-none" id="naam" placeholder="Bijv. Retrospective periode 4" value="Retrospective periode <?= $Auth->getPeriode() ?>" required>

                            </div>
                            <div class="mb-3">
                                <label for="naam" class="form-label">Deadline <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="datum" class="form-control bg-transparent shadow-none" id="datum" required>
                            </div>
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

    <main class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Retrospectives</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="text-black">Retrospectives</h1>
                <?php if ($Auth->checkIfDocent()): ?>
                    <a href="retrospective.php" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#retrospective-toevoegen">Retrospective toevoegen</a>
                <?php endif; ?>
            </div>

            <?= $Auth->renderSucces(); ?>
            <?= $Auth->renderError() ?>

            <?php if (empty($Retrospectives->fetchAll())): ?>
                <div class="p-3 border border-secondary-subtle bg-light">Er zijn geen retrospectives gevonden.</div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Naam</th>
                            <th scope="col">Deadline</th>
                            <th scope="col">Aangemaakt door</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Retrospectives->fetchAll() as $retrospective): ?>

                            <tr>
                                <td><?= htmlspecialchars($retrospective['naam']) ?></td>
                                <?php if ($retrospective['deadline'] == null): ?>
                                    <td>Geen deadline</td>
                                <?php else: ?>
                                    <td><?= htmlspecialchars(date('d-m-Y H:i', strtotime($retrospective['deadline']))) ?></td>
                                <?php endif; ?>
                                <td><?= htmlspecialchars($retrospective['achternaam']) ?>, <?= htmlspecialchars($retrospective['voornaam']) ?></td>
                                <?php if ($Auth->checkIfDocent()): ?>
                                    <?php if ($retrospective['deadline'] !== null && $retrospective['deadline'] <= $current_time): ?>
                                    <td width="10%">
                                        <span class="badge rounded-pill fw-lighter bg-danger">
                                            Deadline verstreken
                                        </span>
                                    </td>
                                    <?php else: ?>
                                    <td width="7%">
                                        <span class="badge rounded-pill fw-lighter <?= $retrospective['status'] == 'actief' ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= htmlspecialchars($retrospective['status']) ?>
                                        </span>
                                    </td>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if ($retrospective['deadline'] !== null && $retrospective['deadline'] <= $current_time): ?>
                                    <td width="10%">
                                        <span class="badge rounded-pill fw-lighter bg-danger">
                                            Deadline verstreken
                                        </span>
                                    </td>
                                    <?php else: ?>
                                    <td width="10%">
                                        <?php if ($Retrospectives->fetchStatus($retrospective['id'])): ?>
                                            <span class="badge rounded-pill fw-lighter <?= $Retrospectives->fetchStatus($retrospective['id'])[0]['status'] == 'actief' ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= htmlspecialchars($Retrospectives->fetchStatus($retrospective['id'])[0]['status']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill fw-lighter bg-secondary">
                                                Onafgerond
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <td width="14%">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="retrospective.php?id=<?= $retrospective['id'] ?>"
                                            class="text text-decoration-none me-2">
                                            Bekijken
                                        </a>
                                        <?php if ($Auth->checkIfDocent()): ?>
                                            <?php if ($retrospective['status'] == 'Actief'): ?>
                                                <form action="" method="POST" class="d-inline m-0">
                                                    <?= $Auth->genereerTokenInput() ?>
                                                    <input type="hidden" name="input" value="<?= base64_encode($retrospective['id']) ?>">
                                                    <button type="submit" name="archiveren"
                                                        class="btn btn-link text p-0 m-0 text-decoration-none fw-regular"
                                                        data-bs-toggle="tooltip"
                                                        title="Archiveren">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-archive" viewBox="0 0 16 16">
                                                            <path d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form action="" method="POST" class="d-inline m-0">
                                                    <?= $Auth->genereerTokenInput() ?>
                                                    <input type="hidden" name="input" value="<?= base64_encode($retrospective['id']) ?>">
                                                    <button type="submit" name="onarchiveren"
                                                        class="btn btn-link text p-0 m-0 text-decoration-none fw-regular"
                                                        data-bs-toggle="tooltip"
                                                        title="Onarchiveren">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-archive-fill" viewBox="0 0 16 16">
                                                            <path d="M12.643 15C13.979 15 15 13.845 15 12.5V5H1v7.5C1 13.845 2.021 15 3.357 15zM5.5 7h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1M.8 1a.8.8 0 0 0-.8.8V3a.8.8 0 0 0 .8.8h14.4A.8.8 0 0 0 16 3V1.8a.8.8 0 0 0-.8-.8z" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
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
    <script src="assets/js/validatie.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>