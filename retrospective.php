<?php
require('./vendor/autoload.php');

use App\Models\Auth;
use App\Models\Gebruikers;
use App\Models\Teams;
use App\Models\Retrospectives;

$Auth = new Auth();
$Gebruiker = new Gebruikers($Auth);
$lid = new Teams($Auth);
$Retrospective = new Retrospectives($Auth);

$Auth->checkInlog();
$id = (int) $_GET['id'];
$retro = $Retrospective->fetchRetrospective($id);

if (isset($_POST['invullen'])) {
    $Retrospective->invullen($id, $_POST);
}

if (isset($_POST['bewerken'])) {
    $Retrospective->bewerken($id, $_POST['naam'], $_POST['datum']);
}

if (isset($_POST['verwijderen'])) {
    $Retrospective->verwijderen($id);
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
    <link rel="stylesheet" href="assets/css/bootstrap-icons.css">

    <title><?= htmlspecialchars($retro['naam']) ?> - RetroSprint</title>
</head>

<body>
    <?= $Auth->renderNav(); ?>

    <?php if ($Auth->checkIfDocent()): ?>
        <div class="modal fade" id="retrospective-bewerken" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="retrospective-bewerkenLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="retrospective-bewerkenLabel">Retrospective bewerken</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="POST" class="needs-validation" id="form" novalidate>
                            <?= $Auth->genereerTokenInput() ?>
                            <?= $Auth->renderError() ?>

                            <div class="mb-3">
                                <label for="naam" class="form-label">Naam <span class="text-danger">*</span></label>
                                <input type="text" name="naam" class="form-control bg-transparent shadow-none" id="naam" placeholder="Bijv. Retrospective periode 4" value="<?= htmlspecialchars($retro['naam']) ?>" required>

                            </div>
                            <div class="mb-3">
                                <label for="naam" class="form-label">Deadline <span class="text-muted small">(optioneel)</span></label>
                                <input type="datetime-local" name="datum" value="<?= ($retro['deadline'] !== null) ? date('Y-m-d H:i', strtotime($retro['deadline'])) : null ?>" class="form-control bg-transparent shadow-none" id="datum">
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                        <button type="submit" name="bewerken" class="btn btn-primary">
                            <span id="buttonText">bewerken</span>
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
                    <li class="breadcrumb-item"><a href="retrospectives.php" class="text text-decoration-none">Retrospectives</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($retro['naam']) ?></li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="text-black"><?= $retro['naam'] ?></h1>
                <div class="d-flex align-items-center">
                    <div class="me-auto">
                        <?php if ($retro['deadline'] == null): ?>
                            <span>Geen deadline</span>
                        <?php else: ?>
                            <?php if ($retro['deadline'] !== null && $retro['deadline'] <= $current_time): ?>
                                <span class="badge rounded-pill bg-danger align-middle">
                                    Deadline verstreken
                                </span>
                            <?php else: ?>
                                <span><?= htmlspecialchars(date('d-m-Y H:i', strtotime($retro['deadline']))) ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if ($Auth->checkIfDocent()): ?>
                            <span class="ms-3 badge rounded-pill fw-lighter <?= $retro['status'] == 'actief' ? 'bg-success' : 'bg-secondary' ?> align-middle">
                                <?= htmlspecialchars($retro['status']) ?>
                            </span>

                            <a href="retrospective.php" class="ms-2 btn btn-primary" data-bs-toggle="modal" data-bs-target="#retrospective-bewerken">Bewerken</a>

                            <form action="" method="POST" class="d-inline">
                                <?= $Auth->genereerTokenInput() ?>

                                <button type="submit" name="verwijderen"
                                    class="btn btn-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                        <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                    </svg>

                                    Verwijderen
                                </button>
                            </form>
                        <?php else: ?>
                            <?php if ($Retrospective->fetchStatus($retro['id'])): ?>
                                <span class="ms-3 badge rounded-pill fw-lighter <?= $Retrospective->fetchStatus($retro['id'])[0]['status'] == 'actief' ? 'bg-success' : 'bg-secondary' ?> align-middle">
                                    <?= htmlspecialchars($Retrospective->fetchStatus($retro['id'])[0]['status']) ?>
                                </span>
                            <?php else: ?>
                                <span class="ms-3 badge rounded-pill fw-lighter bg-secondary">
                                    Onafgerond
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if (!isset($_GET['team'])): ?>
                <form action="" method="POST">
                    <?= $Auth->genereerTokenInput() ?>
                    <?= $Auth->renderSucces(); ?>
                    <?= $Auth->renderError() ?>


                    <?php if (!$Auth->checkIfDocent()): ?>
                        <?php
                        $data = $Retrospective->fetchRetrospectiveData($id, $Auth->fetchGebruikerId());
                        $beoordeling = isset($data['beoordeling']) ? json_decode($data['beoordeling'], true) : null;
                        ?>

                        <?php if ($retro['deadline'] !== null && $retro['deadline'] <= $current_time && $data == []): ?>
                            <div class="melding card p-2 bg-danger border-0 text-white mb-3" role="alert">
                                <p class="card-text">Je kan deze retrospective niet meer invullen omdat de deadline is verstreken.</p>
                            </div>
                        <?php endif; ?>


                        <?php foreach ($lid->fetchTeam() as $lid): ?>
                            <input type="hidden" name="gebruiker-<?= htmlspecialchars($lid['gebruikerID']) ?>" value="<?= htmlspecialchars($lid['gebruikerID']) ?>">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="fw-bold">Naam</th>
                                        <td colspan="3"><?= htmlspecialchars($lid['voornaam']) . " " . htmlspecialchars($lid['achternaam']) ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="col">&nbsp;</th>
                                        <th scope="col">4</th>
                                        <th scope="col">6</th>
                                        <th scope="col">8</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $velden = [
                                        'samenwerking' => 'Samenwerking in de groep',
                                        'coderen' => 'Coderen/werkzaamheden',
                                        'documentatie' => 'Documentatie',
                                        'overleg' => 'Overleg',
                                        'aanwezigheid' => 'Aanwezigheid'
                                    ];

                                    $custom_vragen = $Retrospective->fetchCustomVragen();


                                    $tekstvragen = [];
                                    if ($custom_vragen) {
                                        foreach ($custom_vragen as $vraag) {
                                            $veld_key = str_replace(' ', '_', strtolower($vraag['vraag']));
                                            if ($vraag['is_tekst'] == 1) {
                                                $tekstvragen[] = [
                                                    'key' => $veld_key,
                                                    'vraag' => $vraag['vraag']
                                                ];
                                            } else {
                                                $velden[$veld_key] = $vraag['vraag'];
                                            }
                                        }
                                    }
                                    foreach ($velden as $key => $label): ?>
                                        <?php if (isset($custom_vragen) || (isset($beoordeling) && array_key_exists($key . '-' . $lid['gebruikerID'], $beoordeling))): ?>
                                            <tr>
                                                <th><?= $label ?></th>
                                                <td><input type="radio" class="radiobutton" name="<?= $key ?>-<?= htmlspecialchars($lid['gebruikerID']) ?>" value="4" <?= isset($beoordeling[$key . '-' . $lid['gebruikerID']]) && $beoordeling[$key . '-' . $lid['gebruikerID']] == '4' ? 'checked' : '' ?> <?= isset($beoordeling) || ($retro['deadline'] !== null && $retro['deadline'] <= $current_time) ? 'disabled' : '' ?>></td>
                                                <td><input type="radio" class="radiobutton" name="<?= $key ?>-<?= htmlspecialchars($lid['gebruikerID']) ?>" value="6" <?= isset($beoordeling[$key . '-' . $lid['gebruikerID']]) && $beoordeling[$key . '-' . $lid['gebruikerID']] == '6' ? 'checked' : '' ?> <?= isset($beoordeling) || ($retro['deadline'] !== null && $retro['deadline'] <= $current_time) ? 'disabled' : '' ?>></td>
                                                <td><input type="radio" class="radiobutton" name="<?= $key ?>-<?= htmlspecialchars($lid['gebruikerID']) ?>" value="8" <?= isset($beoordeling[$key . '-' . $lid['gebruikerID']]) && $beoordeling[$key . '-' . $lid['gebruikerID']] == '8' ? 'checked' : '' ?> <?= isset($beoordeling) || ($retro['deadline'] !== null && $retro['deadline'] <= $current_time) ? 'disabled' : '' ?>></td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <?php
                                    if (!empty($tekstvragen)) {
                                        foreach ($tekstvragen as $tekstvraag) {
                                            ?>
                                            <tr>
                                                <th><?= htmlspecialchars($tekstvraag['vraag']) ?></th>
                                                <td colspan="3">
                                                    <textarea 
                                                        class="form-control"
                                                        name="<?= htmlspecialchars($tekstvraag['key']) ?>-<?= htmlspecialchars($lid['gebruikerID']) ?>"
                                                        rows="2"
                                                        <?= isset($beoordeling[$tekstvraag['key'] . '-' . $lid['gebruikerID']]) || ($retro['deadline'] !== null && $retro['deadline'] <= $current_time) ? 'disabled' : '' ?>
                                                    ><?= isset($beoordeling[$tekstvraag['key'] . '-' . $lid['gebruikerID']]) ? htmlspecialchars($beoordeling[$tekstvraag['key'] . '-' . $lid['gebruikerID']]) : '' ?></textarea>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    
                                    ?>
                                </tbody>
                            </table>
                        <?php endforeach ?>
                        <?php if (!isset($beoordeling)): ?>
                            <div class="d-flex justify-content-end">
                                <button type="submit" name="invullen" class="btn btn-primary">
                                    <span id="buttonText">Indienen</span>
                                    <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php
                        $lid = new Teams($Auth);
                        $lid = $lid->fetchAll();

                        if (!empty($lid)) {
                            echo '<table class="table table-striped">';
                            echo '<thead><tr><th>Team nummer</th><th>Leden</th><th>Actie</th></tr></thead>';
                            echo '<tbody>';
                            $teamLeden = [];
                            foreach ($lid as $team) {
                                $teamID = htmlspecialchars($team['teamID']);
                                $voornaam = htmlspecialchars($team['voornaam']);
                                $achternaam = htmlspecialchars($team['achternaam']);
                                if (!isset($teamLeden[$teamID])) {
                                    $teamLeden[$teamID] = [];
                                }
                                $teamLeden[$teamID][] = $voornaam . ' ' . $achternaam;
                            }

                            foreach ($teamLeden as $teamID => $Leden) {
                                echo '<tr>';
                                echo '<td>' . $teamID . '</td>';
                                echo '<td>' . implode(', ', $Leden) . '</td>';
                                echo '<td><a href="retrospective.php?id=' . $id . '&team=' . $teamID . '" class="text text-decoration-none me-2">Inzien</a></td>';
                                echo '</tr>';
                            }
                            echo '</tbody>';
                            echo '</table>';
                        } else {
                            echo '<p>Geen teams gevonden.</p>';
                        }
                        ?>
                    <?php endif; ?>
                </form>
            <?php else: ?>
                <?php if (!$Auth->checkIfDocent()):
                    header('Location: retrospective.php?id=' . $id);
                    exit;
                ?>
                <?php else: ?>
                    <div class="accordion" id="accordion">
                        <?php
                        $teamID = (int) $_GET['team'];
                        foreach ($lid->fetchTeam($teamID) as $lid): ?>
                            <?php
                            $data = $Retrospective->fetchRetrospectiveData($id, $lid['gebruikerID']);
                            $beoordelingen = isset($data['beoordeling']) ? json_decode($data['beoordeling'], true) : null;
                            ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= htmlspecialchars($lid['gebruikerID']) ?>" aria-expanded="false" aria-controls="collapse-<?= htmlspecialchars($lid['gebruikerID']) ?>">
                                        <?= htmlspecialchars($lid['voornaam']) . " " . htmlspecialchars($lid['achternaam']) ?>
                                    </button>
                                </h2>
                                <div id="collapse-<?= htmlspecialchars($lid['gebruikerID']) ?>" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <?php
                                    if (!empty($beoordelingen)) {
                                        $gebruikerIDs = [];
                                        foreach ($beoordelingen as $key => $value) {
                                            if (preg_match('/^gebruiker-(\d+)$/', $key, $matches)) {
                                                $gebruikerIDs[] = (int)$matches[1];
                                            }
                                        }

                                        foreach ($gebruikerIDs as $userId) {
                                            $studentArr = $Gebruiker->fetchNaam($userId);
                                            $studentString = $studentArr ? $studentArr['voornaam'] . ' ' . $studentArr['achternaam'] : 'Onbekende student';

                                            echo '<table class="table table-bordered">';
                                            echo '<thead>';
                                            echo '<tr>';
                                            echo '<th class="fw-bold">Naam</th>';
                                            echo '<td colspan="3">' . htmlspecialchars($studentString) . '</td>';
                                            echo '</tr>';
                                            echo '<tr>';
                                            echo '<th scope="col">&nbsp;</th>';
                                            echo '<th scope="col">4</th>';
                                            echo '<th scope="col">6</th>';
                                            echo '<th scope="col">8</th>';
                                            echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';

                                            $velden = [
                                                'samenwerking' => 'Samenwerking in de groep',
                                                'coderen' => 'Coderen/werkzaamheden',
                                                'documentatie' => 'Documentatie',
                                                'overleg' => 'Overleg',
                                                'aanwezigheid' => 'Aanwezigheid'
                                            ];

                                            $custom_vragen = $Retrospective->fetchCustomVragen();

                                            if ($custom_vragen) {
                                                foreach ($custom_vragen as $vraag) {
                                                    $velden[str_replace(' ', '_', strtolower($vraag['vraag']))] = $vraag['vraag'];
                                                }
                                            }

                                            foreach ($velden as $key => $label) {
                                                $fieldKey = "{$key}-{$userId}";
                                                if (isset($beoordelingen[$fieldKey])) {
                                                    echo '<tr>';
                                                    echo '<th>' . $label . '</th>';
                                                    for ($rating = 4; $rating <= 8; $rating += 2) {
                                                        $checked = $beoordelingen[$fieldKey] == $rating ? 'checked' : '';
                                                        $disabled = isset($beoordelingen["invullen"]) || ($retro['deadline'] !== null && $retro['deadline'] <= $current_time) ? 'disabled' : '';
                                                        echo '<td><input type="radio" class="radiobutton" name="' . $fieldKey . '" value="' . $rating . '" ' . $checked . ' ' . $disabled . '></td>';
                                                    }
                                                    echo '</tr>';
                                                }
                                            }

                                            echo '</tbody>';
                                            echo '</table>';
                                        }
                                    } else {
                                        echo '<div class="accordion-body">Deze student heeft de retrospective nog niet ingevuld.</div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/validatie.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>