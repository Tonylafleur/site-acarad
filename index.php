<?php
// Définir le titre de la page
$pageTitle = "ACARAD - Accueil";
$pageDescription = "Découvrez ACARAD, une association dédiée à la valorisation des cultures et traditions africaines à travers la mode, l'art et la culture.";

// Inclure le header
include_once 'includes/header.php';
?>

<main>
    <!-- Section 1: Image en arrière-plan visible (Hero Section) -->
    <section class="hero-section text-white text-center d-flex align-items-center justify-content-center py-5">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">ACARAD</h1>
            <p class="lead mb-5">
                Une association dédiée à la valorisation des cultures et traditions africaines au travers de la mode, l'art et la culture.
            </p>
            <a href="missions" class="btn btn-outline-light btn-lg mx-2">Découvrir nos missions</a>
            <a href="dons" class="btn btn-primary btn-lg mx-2">Faire un don</a>
        </div>
    </section>

    <!-- Section 2: ACARAD et sa définition (avec image en arrière-plan) -->
    <section class="definition-section py-5 text-center text-dark">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold mb-4">Qui sommes-nous ?</h2>
                    <p class="fs-5">
                        **ACARAD** est bien plus qu'une simple association. Nous sommes un pont culturel,
                        une plateforme vibrante qui œuvre à faire rayonner la richesse inestimable
                        des cultures et traditions africaines. À travers des initiatives innovantes
                        dans la **mode**, l'**art** et les **expressions culturelles**, nous cherchons
                        à créer des dialogues, à éduquer et à inspirer.
                    </p>
                    <p class="fs-5">
                        Nous nous adressons à la communauté africaine, européenne et au reste du monde,
                        convaincus que la diversité est une source intarissable d'enrichissement mutuel.
                        Notre action repose sur le soutien précieux de nos donateurs financiers,
                        matériels et de nos bénévoles dévoués.
                    </p>
                    <a href="objectifs" class="btn btn-outline-dark btn-lg mt-4">Nos objectifs stratégiques</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Nos Diversités (6 images) - Adapté pour être des cartes stylisées avec icônes si pas d'images spécifiques -->
    <section class="diversities-section py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Nos Diversités en Action</h2>
            <div class="row g-4">
                <!-- Carte 1: Mode -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm custom-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-person-bounding-box display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">La Mode Africaine</h5>
                            <p class="card-text">Créations vibrantes et savoir-faire ancestral.</p>
                            <a href="activites#mode" class="btn btn-sm btn-outline-dark mt-2">Découvrir</a>
                        </div>
                    </div>
                </div>
                <!-- Carte 2: Art -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm custom-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-palette-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">L'Art Contemporain</h5>
                            <p class="card-text">Peinture, sculpture, et expressions modernes.</p>
                            <a href="activites#art" class="btn btn-sm btn-outline-dark mt-2">Découvrir</a>
                        </div>
                    </div>
                </div>
                <!-- Carte 3: Musique et Danse -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm custom-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-music-note-beamed display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Musique & Danse</h5>
                            <p class="card-text">Rythmes envoûtants et chorégraphies dynamiques.</p>
                            <a href="activites#musique" class="btn btn-sm btn-outline-dark mt-2">Découvrir</a>
                        </div>
                    </div>
                </div>
                <!-- Carte 4: Gastronomie -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm custom-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-cup-hot-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Gastronomie</h5>
                            <p class="card-text">Voyage culinaire aux saveurs authentiques.</p>
                            <a href="activites#gastronomie" class="btn btn-sm btn-outline-dark mt-2">Découvrir</a>
                        </div>
                    </div>
                </div>
                <!-- Carte 5: Littérature -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm custom-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-book-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Littérature Africaine</h5>
                            <p class="card-text">Récits inspirants et voix du continent.</p>
                            <a href="activites#litterature" class="btn btn-sm btn-outline-dark mt-2">Découvrir</a>
                        </div>
                    </div>
                </div>
                <!-- Carte 6: Patrimoine & Histoire -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm custom-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-globe-americas display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Patrimoine & Histoire</h5>
                            <p class="card-text">Un passé riche, un futur prometteur.</p>
                            <a href="activites#patrimoine" class="btn btn-sm btn-outline-dark mt-2">Découvrir</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4: Géolocalisation avec une carte Google Maps -->
    <section class="geolocation-section py-5 text-dark bg-white">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Où nous trouver ?</h2>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-lg p-3">
                        <div class="card-body text-center">
                            <p class="lead">Notre bureau principal est situé ici :</p>
                            <p class="mb-4"><i class="bi bi-geo-alt-fill me-2"></i> 123 Rue de l'Afrique, 75001 Paris, France</p>
                            <!-- Intégration de Google Maps -->
                            <div class="map-responsive">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.991628170889!2d2.2922926156711757!3d48.85837007928746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e2964e34e2d%3A0x8ddca9ee3807ef07!2sTour%20Eiffel!5e0!3m2!1sfr!2sfr!4v1678912345678!5m2!1sfr!2sfr" 
                                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" 
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <p class="mt-4">N'hésitez pas à nous rendre visite ou à nous contacter !</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Appel à l'action pour les dons (conservé de la version précédente) -->
    <section class="call-to-action text-center bg-dark text-white p-5 my-5 rounded shadow-lg">
        <h2 class="mb-4 display-5 fw-bold">Votre soutien fait la différence !</h2>
        <p class="lead">
            ACARAD dépend de la générosité de ses membres et de ses sympathisants pour continuer ses actions.
            Chaque don, qu'il soit financier, matériel ou sous forme de temps bénévole, nous aide à réaliser nos projets.
        </p>
        <a href="dons" class="btn btn-primary btn-lg mx-2">Faire un don financier</a>
        <a href="contact" class="btn btn-outline-light btn-lg mx-2">Devenir bénévole</a>
    </section>

</main>

<?php
// Inclure le footer global
include_once 'includes/footer.php';
?>