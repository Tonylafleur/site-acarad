<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : "ACARAD"; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : "ACARAD est une association qui promeut la valorisation des cultures et traditions africaines au travers de la mode, l'art, la culture."; ?>">
    <meta name="keywords" content="ACARAD, culture africaine, mode africaine, art africain, traditions africaines, association, valorisation culturelle">
    <meta name="author" content="ACARAD">

    <!-- Favicon -->
    <link rel="icon" href="assets/icons/favicon.ico" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmRjXCbTkjXhS1nOFEf/zprlA3zI" crossorigin="anonymous">
    
    <!-- Bootstrap Icons (pour les icônes de carte et autres si besoin) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Votre propre feuille de style -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="assets/img/logo-acarad.png" alt="Logo ACARAD" height="40" class="d-inline-block align-text-top">
                <span class="ms-2 fw-bold d-none d-sm-inline">ACARAD</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" aria-current="page" href="/">Accueil</a>
                    </li>

                    <!-- Menu Objectifs Stratégiques avec Sous-menus -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo (in_array(basename($_SERVER['PHP_SELF']), ['objectifs.php', 'missions.php', 'cibles.php'])) ? 'active' : ''; ?>" href="#" id="navbarDropdownObjectifs" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Objectifs Stratégiques
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownObjectifs">
                            <li><a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF']) == 'objectifs.php') ? 'active' : ''; ?>" href="objectifs">Objectifs</a></li>
                            <li><a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF']) == 'missions.php') ? 'active' : ''; ?>" href="missions">Missions</a></li>
                            <li><a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF']) == 'cibles.php') ? 'active' : ''; ?>" href="cibles">Cibles</a></li>
                        </ul>
                    </li>

                    <!-- Menu Évènements avec Sous-menus -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo (in_array(basename($_SERVER['PHP_SELF']), ['activites.php', 'perspectives.php'])) ? 'active' : ''; ?>" href="#" id="navbarDropdownEvenements" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Evènements
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownEvenements">
                            <li><a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF']) == 'activites.php') ? 'active' : ''; ?>" href="activites">Activités</a></li>
                            <li><a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF']) == 'perspectives.php') ? 'active' : ''; ?>" href="perspectives">Perspectives</a></li>
                        </ul>
                    </li>

                    <!-- Menu Partenariat avec Sous-menus -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo (in_array(basename($_SERVER['PHP_SELF']), ['adhesion.php', 'nous-soutenir.php'])) ? 'active' : ''; ?>" href="#" id="navbarDropdownPartenariat" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Partenariat
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownPartenariat">
                            <!-- J'ai supposé que "Adhésion" pourrait être une page séparée ou une section dans "nous-soutenir" -->
                            <!-- Pour l'instant, je vais créer un lien factice pour 'adhesion.php' -->
                            <li><a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF']) == 'adhesion.php') ? 'active' : ''; ?>" href="adhesion">Adhésion</a></li>
                            <li><a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF']) == 'dons.php') ? 'active' : ''; ?>" href="dons">Nous soutenir</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>" href="contact">Contact</a>
                    </li>
                    
                    <!-- Sélecteur de langues avec drapeaux -->
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownLang" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="assets/icons/flag-fr.png" alt="Français" class="lang-flag me-1" width="20"> FR
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownLang">
                            <li><a class="dropdown-item" href="?lang=fr"><img src="assets/icons/flag-fr.png" alt="Français" class="lang-flag me-1" width="20"> Français</a></li>
                            <li><a class="dropdown-item" href="?lang=en"><img src="assets/icons/flag-en.png" alt="English" class="lang-flag me-1" width="20"> English</a></li>
                            <li><a class="dropdown-item" href="?lang=ru"><img src="assets/icons/flag-ru.png" alt="Русский" class="lang-flag me-1" width="20"> Русский</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>