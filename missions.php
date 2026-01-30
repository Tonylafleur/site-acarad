<?php
// Définir le titre de la page
$pageTitle = "ACARAD - Nos Missions et Engagements";
$pageDescription = "Découvrez les missions et valeurs fondamentales d'ACARAD pour la promotion des cultures africaines.";

// Inclure le header
include_once 'includes/header.php';
?>

<main>
    <!-- Section d'introduction avec image en arrière-plan -->
    <section class="hero-section-page hero-missions text-white text-center d-flex align-items-center justify-content-center py-5">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Nos Missions</h1>
            <p class="lead mb-0">
                Agir concrètement pour la valorisation et le partage des richesses culturelles africaines.
            </p>
        </div>
    </section>

    <!-- Section: Nos engagements -->
    <section class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-4">Nos Engagements Profonds</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <p class="lead text-center mb-5">
                        ACARAD s'engage à être un acteur clé dans la préservation, la promotion et la diffusion
                        des cultures et traditions africaines. Nous croyons fermement que ces patrimoines
                        sont des sources inestimables d'inspiration, d'apprentissage et de connexion humaine.
                        Notre engagement se manifeste par des actions concrètes et un dévouement sans faille
                        envers nos communautés et nos partenaires.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Nos missions (6 cartes) -->
    <section class="py-5 bg-white text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Nos Missions Principales</h2>
            <div class="row g-4 mb-5">
                <!-- Mission 1: Valoriser -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-star-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Valoriser le Patrimoine</h5>
                            <p class="card-text">Mettre en avant les arts, la mode, la musique, la danse et les traditions comme des trésors vivants.</p>
                        </div>
                    </div>
                </div>
                <!-- Mission 2: Éduquer -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-book-half display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Éduquer et Sensibiliser</h5>
                            <p class="card-text">Organiser des ateliers, conférences et programmes éducatifs pour toutes les générations.</p>
                        </div>
                    </div>
                </div>
                <!-- Mission 3: Connecter -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-share-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Connecter les Cultures</h5>
                            <p class="card-text">Créer des ponts entre les communautés, favorisant le dialogue interculturel et la compréhension mutuelle.</p>
                        </div>
                    </div>
                </div>
                <!-- Mission 4: Soutenir -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-hand-heart-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Soutenir les Créateurs</h5>
                            <p class="card-text">Offrir un accompagnement et une visibilité aux artistes, artisans et designers africains.</p>
                        </div>
                    </div>
                </div>
                <!-- Mission 5: Diffuser -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-megaphone-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Diffuser l'Influence</h5>
                            <p class="card-text">Promouvoir la mode et l'art africains comme vecteurs d'expression et d'innovation.</p>
                        </div>
                    </div>
                </div>
                <!-- Mission 6: Accompagner -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-person-fill-gear display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Accompagner le Développement</h5>
                            <p class="card-text">Contribuer au développement local par des projets socio-culturels durables en Afrique.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Images illustratives des missions -->
            <div class="row g-4 mt-5">
                <div class="col-md-4">
                    <img src="assets/img/mission-illustration-1.jpg" class="img-fluid rounded shadow-sm" alt="Illustration mission 1">
                </div>
                <div class="col-md-4">
                    <img src="assets/img/mission-illustration-2.jpg" class="img-fluid rounded shadow-sm" alt="Illustration mission 2">
                </div>
                <div class="col-md-4">
                    <img src="assets/img/mission-illustration-3.jpg" class="img-fluid rounded shadow-sm" alt="Illustration mission 3">
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Nos valeurs (3 cartes) -->
    <section class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Nos Valeurs Fondamentales</h2>
            <div class="row g-4 justify-content-center">
                <!-- Valeur 1: Respect -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-hand-thumbs-up-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Respect</h5>
                            <p class="card-text">Nous valorisons chaque culture et chaque individu avec une ouverture d'esprit et un respect mutuel.</p>
                        </div>
                    </div>
                </div>
                <!-- Valeur 2: Authenticité -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-gem display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Authenticité</h5>
                            <p class="card-text">Nous nous engageons à présenter les cultures africaines dans leur essence véritable, loin des stéréotypes.</p>
                        </div>
                    </div>
                </div>
                <!-- Valeur 3: Partage -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-people display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Partage</h5>
                            <p class="card-text">Nous cultivons un esprit de générosité, de collaboration et d'échange pour un enrichissement commun.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
// Inclure le footer global
include_once 'includes/footer.php';
?>