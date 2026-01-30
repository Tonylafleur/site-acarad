<?php
// Définir le titre de la page
$pageTitle = "ACARAD - Nos Activités Culturelles";
$pageDescription = "Découvrez les nombreuses activités d'ACARAD : peinture, sculpture, textile, musique, mode et expositions.";

// Inclure le header
include_once 'includes/header.php';
?>

<main>
    <!-- Section d'introduction avec image en arrière-plan -->
    <section class="hero-section-page hero-activites text-white text-center d-flex align-items-center justify-content-center py-5">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Nos Activités Culturelles</h1>
            <p class="lead mb-0">
                Explorez la richesse et la diversité des expressions artistiques africaines.
            </p>
        </div>
    </section>

    <!-- Section Carrousel principal (6 images) -->
    <section class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Moments Forts d'ACARAD</h2>
            <div id="mainCarousel" class="carousel slide carousel-fade shadow-lg rounded" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data_bs-target="#mainCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="5" aria-label="Slide 6"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/img/activites/carousel-main-1.jpg" class="d-block w-100 rounded" alt="Activité 1">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Défilé de Mode "Racines et Avenir"</h5>
                            <p>Nos créateurs repoussent les limites de l'élégance africaine.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/carousel-main-2.jpg" class="d-block w-100 rounded" alt="Activité 2">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Exposition "Couleurs du Continent"</h5>
                            <p>Une collection vibrante d'œuvres d'art contemporain.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/carousel-main-3.jpg" class="d-block w-100 rounded" alt="Activité 3">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Atelier de Sculpture Traditionnelle</h5>
                            <p>Apprentissage des techniques ancestrales avec des maîtres artisans.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/carousel-main-4.jpg" class="d-block w-100 rounded" alt="Activité 4">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Concert "Rythmes d'Afrique"</h5>
                            <p>Une soirée inoubliable avec des artistes talentueux.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/carousel-main-5.jpg" class="d-block w-100 rounded" alt="Activité 5">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Conférence "L'Influence de l'Art Textile"</h5>
                            <p>Discussion approfondie sur l'importance du tissu dans la culture africaine.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/carousel-main-6.jpg" class="d-block w-100 rounded" alt="Activité 6">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Initiation à la Danse Africaine</h5>
                            <p>Découvrez la joie et l'énergie des mouvements traditionnels.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Section: Peinture (Carrousel de 5 images) -->
    <section id="peinture" class="py-5 bg-white text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5"><i class="bi bi-brush-fill me-3 text-primary"></i> L'Art de la Peinture</h2>
            <div id="peintureCarousel" class="carousel slide shadow-lg rounded" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#peintureCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#peintureCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#peintureCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#peintureCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#peintureCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/img/activites/peinture-1.jpg" class="d-block w-100 rounded" alt="Peinture 1">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Tableau Abstraction Africaine</h5>
                            <p>Une œuvre contemporaine inspirée des motifs traditionnels.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/peinture-2.jpg" class="d-block w-100 rounded" alt="Peinture 2">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Portrait d'une Reine Yoruba</h5>
                            <p>La force et la grâce à travers le pinceau.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/peinture-3.jpg" class="d-block w-100 rounded" alt="Peinture 3">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Scène de Marché Africain</h5>
                            <p>L'effervescence et les couleurs de la vie quotidienne.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/peinture-4.jpg" class="d-block w-100 rounded" alt="Peinture 4">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Fresque Murale Tribale</h5>
                            <p>Un hommage aux symboles ancestraux.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/peinture-5.jpg" class="d-block w-100 rounded" alt="Peinture 5">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Artiste en Plein Travail</h5>
                            <p>Capture d'un instant de création.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#peintureCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#peintureCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Section: Sculpture (Carrousel de 5 images) -->
    <section id="sculpture" class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5"><i class="bi bi-person-bounding-box me-3 text-primary"></i> L'Art de la Sculpture</h2>
            <div id="sculptureCarousel" class="carousel slide shadow-lg rounded" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#sculptureCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#sculptureCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#sculptureCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#sculptureCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#sculptureCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/img/activites/sculpture-1.jpg" class="d-block w-100 rounded" alt="Sculpture 1">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Masque Traditionnel Senufo</h5>
                            <p>Symbole de sagesse et de protection.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/sculpture-2.jpg" class="d-block w-100 rounded" alt="Sculpture 2">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Statue Ashanti en Bronze</h5>
                            <p>Une pièce maîtresse de l'art métallurgique.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/sculpture-3.jpg" class="d-block w-100 rounded" alt="Sculpture 3">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Sculpture Abstraite Moderne</h5>
                            <p>Fusion des formes contemporaines et africaines.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/sculpture-4.jpg" class="d-block w-100 rounded" alt="Sculpture 4">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Couple Dogon en Bois</h5>
                            <p>Représentation de l'harmonie et de la dualité.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/sculpture-5.jpg" class="d-block w-100 rounded" alt="Sculpture 5">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Démonstration de Sculpture sur Bois</h5>
                            <p>L'art du détail et de la patience.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#sculptureCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#sculptureCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Section: Textile (Carrousel de 5 images) -->
    <section id="textile" class="py-5 bg-white text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5"><i class="bi bi-grid-fill me-3 text-primary"></i> L'Art du Textile</h2>
            <div id="textileCarousel" class="carousel slide shadow-lg rounded" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#textileCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#textileCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#textileCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#textileCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#textileCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/img/activites/textile-1.jpg" class="d-block w-100 rounded" alt="Textile 1">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Tissu Bogolan du Mali</h5>
                            <p>Des motifs symboliques teints à la boue fermentée.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/textile-2.jpg" class="d-block w-100 rounded" alt="Textile 2">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Wax Coloré et Imprimé</h5>
                            <p>L'icône de la mode africaine moderne.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/textile-3.jpg" class="d-block w-100 rounded" alt="Textile 3">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Kente du Ghana</h5>
                            <p>Tissu royal aux couleurs vives et motifs complexes.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/textile-4.jpg" class="d-block w-100 rounded" alt="Textile 4">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Atelier de Teinture Naturelle</h5>
                            <p>L'artisanat textile et ses secrets.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/textile-5.jpg" class="d-block w-100 rounded" alt="Textile 5">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Vêtement en Coton Bio Africain</h5>
                            <p>Quand tradition et écologie se rencontrent.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#textileCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#textileCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Section: Musique (Carrousel de 5 images) -->
    <section id="musique" class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5"><i class="bi bi-music-note-beamed me-3 text-primary"></i> L'Univers de la Musique</h2>
            <div id="musiqueCarousel" class="carousel slide shadow-lg rounded" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#musiqueCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#musiqueCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#musiqueCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#musiqueCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#musiqueCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/img/activites/musique-1.jpg" class="d-block w-100 rounded" alt="Musique 1">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Concert de Kora Envoûtant</h5>
                            <p>Les mélodies douces de l'instrument emblématique.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/musique-2.jpg" class="d-block w-100 rounded" alt="Musique 2">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Groupe de Percussionnistes</h5>
                            <p>L'énergie contagieuse des djembés et des tambours.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/musique-3.jpg" class="d-block w-100 rounded" alt="Musique 3">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Chanteuse Afro-Soul sur Scène</h5>
                            <p>Une voix puissante et pleine d'émotion.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/musique-4.jpg" class="d-block w-100 rounded" alt="Musique 4">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Atelier d'Initiation aux Instruments</h5>
                            <p>Découverte des sonorités africaines traditionnelles.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/activites/musique-5.jpg" class="d-block w-100 rounded" alt="Musique 5">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-2 rounded">
                            <h5>Danseurs Traditionnels en Plein Mouvement</h5>
                            <p>La fusion de la musique et de la danse.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#musiqueCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#musiqueCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Section: Mode (Grille de 10 images) -->
    <section id="mode" class="py-5 bg-white text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5"><i class="bi bi-person-bounding-box me-3 text-primary"></i> La Mode Africaine</h2>
            <div class="row g-4">
                <?php for ($i = 1; $i <= 10; $i++): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm custom-img-card">
                        <img src="assets/img/activites/mode-<?php echo $i; ?>.jpg" class="card-img-top" alt="Mode <?php echo $i; ?>">
                        <div class="card-body p-2">
                            <p class="card-text small mb-0">Description de la tenue <?php echo $i; ?>. Élégance et modernité africaine.</p>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- Section: Exposition (Grille de 5 images) -->
    <section id="exposition" class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5"><i class="bi bi-easel-fill me-3 text-primary"></i> Nos Expositions</h2>
            <div class="row g-4 justify-content-center">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm custom-img-card">
                        <img src="assets/img/activites/expo-<?php echo $i; ?>.jpg" class="card-img-top" alt="Exposition <?php echo $i; ?>">
                        <div class="card-body p-2">
                            <p class="card-text small mb-0">Détails de l'exposition <?php echo $i; ?>. Un voyage visuel.</p>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

</main>

<?php
// Inclure le footer global
include_once 'includes/footer.php';
?>