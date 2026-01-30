<?php
// Définir le titre de la page
$pageTitle = "ACARAD - Nos Perspectives d'Avenir";
$pageDescription = "Découvrez la vision d'avenir d'ACARAD, nos projets futurs et les événements à venir et passés.";

// Inclure le header
include_once 'includes/header.php';
?>

<main>
    <!-- Section d'introduction avec image en arrière-plan -->
    <section class="hero-section-page hero-perspectives text-white text-center d-flex align-items-center justify-content-center py-5">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Perspectives d'Avenir</h1>
            <p class="lead mb-4">
                Construire ensemble le futur des cultures africaines.
            </p>
            <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                <a href="#evenements-a-venir" class="btn btn-primary btn-lg">Évènements à venir</a>
                <a href="#evenements-passes" class="btn btn-outline-light btn-lg">Évènements passés</a>
            </div>
        </div>
    </section>

    <!-- Section: Notre vision 2025-2030 -->
    <section class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-4">Notre Vision 2025-2030</h2>
            <p class="text-center lead mb-5">
                Transformer l'éducation et la culture par l'innovation et la collaboration. Nous aspirons à un monde où les cultures africaines sont célébrées, comprises et intégrées comme une richesse universelle.
            </p>

            <div class="row g-4">
                <!-- Vision 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-globe display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Rayonnement International</h5>
                            <p class="card-text">Établir ACARAD comme un acteur majeur de la promotion culturelle africaine sur la scène mondiale.</p>
                        </div>
                    </div>
                </div>
                <!-- Vision 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-person-workspace display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Plateforme Collaborative</h5>
                            <p class="card-text">Développer une plateforme numérique interactive pour connecter artistes, chercheurs et passionnés.</p>
                        </div>
                    </div>
                </div>
                <!-- Vision 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-award-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Excellence Pédagogique</h5>
                            <p class="card-text">Créer des programmes éducatifs de référence sur les arts et cultures africaines pour tous les âges.</p>
                        </div>
                    </div>
                </div>
                <!-- Vision 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-building-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Centres Culturels Innovants</h5>
                            <p class="card-text">Ouvrir des espaces physiques dédiés à la création, l'exposition et l'apprentissage.</p>
                        </div>
                    </div>
                </div>
                <!-- Vision 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-stars display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Impact Social Fort</h5>
                            <p class="card-text">Renforcer le lien social et l'autonomisation des jeunes à travers des projets culturels.</p>
                        </div>
                    </div>
                </div>
                <!-- Vision 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-wallet-fill display-3 text-primary mb-3"></i>
                            <h5 class="card-title fw-bold">Autonomie Financière</h5>
                            <p class="card-text">Diversifier les sources de revenus pour assurer une indépendance et une croissance stable.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Évènements à venir -->
    <section id="evenements-a-venir" class="py-5 bg-white text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Évènements à venir</h2>
            <div class="row g-4">
                <!-- Évènement à venir 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-event-card">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            <i class="bi bi-calendar-event me-2"></i> 15 - 17 Septembre 2024
                        </div>
                        <img src="assets/img/event-upcoming-1.jpg" class="card-img-top" alt="Image Évènement 1">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Festival des Arts Africains "Renaissance"</h5>
                            <p class="card-text mb-2">
                                <i class="bi bi-geo-alt-fill me-2"></i> Centre Culturel de la Villette, Paris
                            </p>
                            <p class="card-text small text-muted">Contexte: Célébration de la nouvelle vague artistique africaine.</p>
                            <hr>
                            <h6>Activités :</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Défilés de mode exclusifs</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Expositions d'œuvres contemporaines</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Ateliers de danse et musique</li>
                            </ul>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-ticket-fill me-1"></i> Réserver</a>
                            <a href="#" class="btn btn-outline-dark btn-sm"><i class="bi bi-info-circle-fill me-1"></i> Détails</a>
                        </div>
                    </div>
                </div>
                <!-- Évènement à venir 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-event-card">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            <i class="bi bi-calendar-event me-2"></i> 05 Octobre 2024
                        </div>
                         <img src="assets/img/event-upcoming-2.jpg" class="card-img-top" alt="Image Évènement 2">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Conférence "L'Héritage Textile Africain"</h5>
                            <p class="card-text mb-2">
                                <i class="bi bi-geo-alt-fill me-2"></i> Université de la Sorbonne, Paris
                            </p>
                            <p class="card-text small text-muted">Contexte: Exploration de l'histoire et de l'impact des tissus africains.</p>
                            <hr>
                            <h6>Activités :</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Interventions de chercheurs</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Table ronde avec des designers</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Démonstrations de tissage</li>
                            </ul>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-ticket-fill me-1"></i> S'inscrire</a>
                            <a href="#" class="btn btn-outline-dark btn-sm"><i class="bi bi-info-circle-fill me-1"></i> Détails</a>
                        </div>
                    </div>
                </div>
                <!-- Évènement à venir 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-event-card">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            <i class="bi bi-calendar-event me-2"></i> 20 Novembre 2024
                        </div>
                         <img src="assets/img/event-upcoming-3.jpg" class="card-img-top" alt="Image Évènement 3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Atelier de Cuisine Africaine "Saveurs du Continent"</h5>
                            <p class="card-text mb-2">
                                <i class="bi bi-geo-alt-fill me-2"></i> L'Atelier des Chefs, Lyon
                            </p>
                            <p class="card-text small text-muted">Contexte: Immersion gourmande dans la richesse culinaire africaine.</p>
                            <hr>
                            <h6>Activités :</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Préparation de plats traditionnels</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Dégustation conviviale</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Partage de recettes secrètes</li>
                            </ul>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-ticket-fill me-1"></i> Réserver</a>
                            <a href="#" class="btn btn-outline-dark btn-sm"><i class="bi bi-info-circle-fill me-1"></i> Détails</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Évènements passés -->
    <section id="evenements-passes" class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Évènements passés</h2>
            <div class="row g-4">
                <!-- Évènement passé 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-event-card past-event-card">
                        <div class="card-header bg-secondary text-white text-center fw-bold">
                            <i class="bi bi-calendar-check me-2"></i> 10 Mars 2024
                        </div>
                        <img src="assets/img/event-past-1.jpg" class="card-img-top" alt="Image Évènement Passé 1">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Gala de Charité "Cœurs d'Afrique"</h5>
                            <p class="card-text mb-2">
                                <i class="bi bi-geo-alt-fill me-2"></i> Pavillon Dauphine, Paris
                            </p>
                            <p class="card-text small text-muted">Contexte: Collecte de fonds pour nos projets éducatifs.</p>
                            <hr>
                            <h6>Activités :</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Dîner de gala</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Vente aux enchères d'œuvres</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Concert live</li>
                            </ul>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="#" class="btn btn-outline-dark btn-sm disabled"><i class="bi bi-clock-history me-1"></i> Terminé</a>
                            <a href="#" class="btn btn-outline-dark btn-sm"><i class="bi bi-file-earmark-text-fill me-1"></i> Bilan</a>
                        </div>
                    </div>
                </div>
                <!-- Évènement passé 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-event-card past-event-card">
                        <div class="card-header bg-secondary text-white text-center fw-bold">
                            <i class="bi bi-calendar-check me-2"></i> 25 Février 2024
                        </div>
                        <img src="assets/img/event-past-2.jpg" class="card-img-top" alt="Image Évènement Passé 2">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Exposition "Visages d'Afrique"</h5>
                            <p class="card-text mb-2">
                                <i class="bi bi-geo-alt-fill me-2"></i> Galerie d'Art Étoile, Lyon
                            </p>
                            <p class="card-text small text-muted">Contexte: Photographies et portraits contemporains africains.</p>
                            <hr>
                            <h6>Activités :</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Vernissage</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Rencontre avec les artistes</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Visites guidées</li>
                            </ul>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                             <a href="#" class="btn btn-outline-dark btn-sm disabled"><i class="bi bi-clock-history me-1"></i> Terminé</a>
                            <a href="#" class="btn btn-outline-dark btn-sm"><i class="bi bi-file-earmark-text-fill me-1"></i> Bilan</a>
                        </div>
                    </div>
                </div>
                <!-- Évènement passé 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-event-card past-event-card">
                        <div class="card-header bg-secondary text-white text-center fw-bold">
                            <i class="bi bi-calendar-check me-2"></i> 01 - 03 Février 2024
                        </div>
                        <img src="assets/img/event-past-3.jpg" class="card-img-top" alt="Image Évènement Passé 3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Semaine du Cinéma Africain</h5>
                            <p class="card-text mb-2">
                                <i class="bi bi-geo-alt-fill me-2"></i> Cinéma Les Lumières, Marseille
                            </p>
                            <p class="card-text small text-muted">Contexte: Projection de films primés et avant-premières.</p>
                            <hr>
                            <h6>Activités :</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Projections spéciales</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Débats avec les réalisateurs</li>
                                <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Soirée de clôture</li>
                            </ul>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                             <a href="#" class="btn btn-outline-dark btn-sm disabled"><i class="bi bi-clock-history me-1"></i> Terminé</a>
                            <a href="#" class="btn btn-outline-dark btn-sm"><i class="bi bi-file-earmark-text-fill me-1"></i> Bilan</a>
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