<?php

namespace App\Models;

use App\Models\Auth;
use App\Models\Account;


trait Navigatie
{
    private $auth;
    private $account;

    public function renderNav()
    {
        $this->auth = new Auth();
        $this->account = new Account();

        $pfp = $this->account->fetchGebruikerProfiel();

        $currentPage = basename($_SERVER['PHP_SELF']);

        if ($this->auth->checkIfDocent()) {
            $navLinks = [
                'home' => 'dashboard.php',
                'retrospectives' => 'retrospectives.php',
                'vragen' => 'vragen.php',
                'teams' => 'teams.php',
                'gebruikers' => 'gebruikers.php',
            ];
        } else {
            $navLinks = [
                'home' => 'dashboard.php',
                'retrospectives' => 'retrospectives.php',
                'team' => 'team.php',
            ];
        }
        $navHtml = '
        <nav class="navbar navbar-expand-lg border-bottom border-body">
            <div class="container py-3">
                <a class="navbar-brand d-flex align-items-center" href="./">
                    <img src="assets/img/logo.png" width="300" alt="RetroSprint">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse align-items-center" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
        ';
        
        foreach ($navLinks as $key => $link) {
            $activeClass = ($currentPage == basename($link)) ? 'active' : '';
            $navHtml .= '<li class="nav-item">
                            <a class="nav-link ' . $activeClass . '" href="' . $link . '">' . ucfirst($key) . '</a>
                         </li>';
        }
        
        if($pfp == "assets/img/default.png"){
            $display_image = '<img src="'.$pfp.'" width="40" height="40" class="rounded-circle" alt="User Profile"/>';
        }
        else{
            $display_image = '<img src="data:image/jpeg;base64,'.base64_encode($pfp).'" width="40" height="40" class="rounded-circle" alt="User Profile"/>';
        }

        $navHtml .= '
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-image d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                               '.$display_image.' 
                            </a>
                            <ul class="rounded-0 border-light-subtle dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><b class="dropdown-item">'.$this->auth->fetchGebruiker()['voornaam'].'</b></li>
                                <li><hr class="dropdown-divider border-light-subtle"></li>
                                <li><a class="dropdown-item fw-light font" href="account.php">Account</a></li>
                                <li><a class="dropdown-item fw-light font" href="uitloggen.php">Uitloggen</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        ';        
        return $navHtml;
    }
}
