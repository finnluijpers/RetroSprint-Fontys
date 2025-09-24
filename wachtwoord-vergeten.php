<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">

    <title>Wachtwoord vergeten</title>
</head>

<body>

    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="card p-3 rounded-3" style="width: 375px;">
            <div class="card-body">
                <img src="assets/img/logo.png" width="275" alt="Logo" class="logo mb-3">

                <form method="POST" action="reset-wachtwoord.php" class="needs-validation" id="form" novalidate>
              
                        <div class="mt-3 text-start">
                        <a href="index.php" class="link text-decoration-none">Terug</a>
                    <div class="mb-3"></div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mailadres</label>
                        <input type="email" name="email" class="form-control bg-transparent shadow-none" id="email" placeholder="E-mailadres" required>
                    </div>
                    <button type="submit" name="inloggen" class="btn btn-primary w-100 mt-3">
                        <span id="buttonText">Wachtwoord vergeten</span>
                        <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/validatie.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>

