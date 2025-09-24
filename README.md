# RetroSprint
Challenge RetroSprint
1. Dit project gebruikt een bestand voor enviroment variables. Installeer het volgende met de composer:
   ```
   composer install
   ```
2. Kopieer het bestand `.env.example` en verander de naam `.env.example` => `.env` en verander je environment variables.
## Deze repo clonen zonder bestanden map
Deze stappen zijn vereist voor als je de bestanden map niet in je lokale repo wilt hebben.
```
git clone --no-checkout https://github.com/GildeOpleidingen/RetroSprint.git
cd RetroSprint
git sparse-checkout init --cone
```

**Windows:** 
```
echo /* > .git/info/sparse-checkout
echo !bestanden/ >> .git/info/sparse-checkout
```

**Linux/MacOs:**
```
echo /* > .git/info/sparse-checkout
echo !bestanden/ >> .git/info/sparse-checkout
```

En uiteindelijk:
```
git checkout
```

Het zal wat errors aangeven, maar dit is normaal en heeft geen invloed op het proces.
## Aanmaken van nieuwe formulieren
Bij het aanmaken van formulieren gebruik dit formaat:
```html
<form action="" method="POST" class="needs-validation" id="form" novalidate>
   <?= $Inloggen->renderError() ?> <!-- ERROR DISPLAY (Models\Beveiliging) -->
```

Met deze knop, waarbij je `TEKST` kan veranderen:
```php
<button type="submit" name="TEKST" class="btn btn-primary w-100 mt-3">
   <?= $Inloggen->genereerTokenInput() ?> <!-- CRSF (Models\Beveiliging) -->
    <span id="buttonText">TEKST</span>
    <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
</button>
```

En zorg ervoor dat je de validatie include:
```html
<script src="assets/js/validatie.js"></script>
```

En process een form request met CRSF in de backend:
```php
if ($this->controleerToken($_POST['token']) === false) {
   $this->logError("Ongeldige token");
}
```
