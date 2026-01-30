<?php
include_once('includes/header.php');
?>

    <!-- Header / Section Héro (Image de fond) -->
    <header class="hero-section text-white d-flex align-items-center justify-content-center text-center" id="top-section">
        <div class="overlay"></div> <!-- Pour obscurcir l'image de fond -->
        <div class="container z-index-1">
            <h1 class="display-4 mb-3">Soutenez l'Art et la Culture Africaine</h1>
            <p class="lead mb-4">Votre don permet de préserver et promouvoir le patrimoine culturel africain et d'accompagner les artistes contemporains, assurant la transmission de ces richesses aux générations futures.</p>
            <a href="#donation-form-section" class="btn btn-primary btn-lg custom-cta-btn mb-5">Faire un don</a>
            <div class="scroll-down-arrow">
                <a href="#impact-section" class="text-white text-decoration-none">
                    <i class="fas fa-chevron-down fa-2x animate-bounce"></i>
                    <p class="mt-2">Découvrez l'impact</p>
                </a>
            </div>
        </div>
    </header>

    <!-- Section: L'impact concret de votre don -->
    <section id="impact-section" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4">L'impact concret de votre don</h2>
            <p class="lead mb-5">Chaque contribution, petite ou grande, fait une différence tangible et directe sur le terrain. Voici comment vous aidez :</p>
            <div class="row">
                <!-- Carte 1: Soutien aux artistes -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="fas fa-palette fa-3x text-primary mb-3"></i>
                        <h3 class="h5 card-title">Soutien aux artistes</h3>
                        <p class="card-text">Financement de matériel, d'ateliers et d'expositions pour les artistes émergents et établis. <br><em>Plus de 50 artistes soutenus l'année dernière !</em></p>
                    </div>
                </div>
                <!-- Carte 2: Programmes éducatifs -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="fas fa-school fa-3x text-success mb-3"></i>
                        <h3 class="h5 card-title">Programmes éducatifs</h3>
                        <p class="card-text">Ateliers et formations pour transmettre les techniques artistiques traditionnelles aux jeunes générations. <br><em>Déjà 300 enfants sensibilisés !</em></p>
                    </div>
                </div>
                <!-- Carte 3: Préservation culturelle -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="fas fa-mask fa-3x text-info mb-3"></i>
                        <h3 class="h5 card-title">Préservation culturelle</h3>
                        <p class="card-text">Documentation et conservation des formes d'art traditionnelles menacées de disparition. <br><em>150 œuvres déjà numérisées !</em></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Pourquoi votre soutien est essentiel -->
    <section id="why-essential-section" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="images/why_essential_image.jpg" alt="Enfants participant à un atelier d'art africain" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-md-6">
                    <h2 class="mb-4">Pourquoi votre soutien est essentiel</h2>
                    <p class="lead">L'art et la culture africaine sont des piliers de l'identité et de l'histoire humaine, mais beaucoup sont menacés par le manque de ressources et la modernisation. L'ACARAD s'engage à être un pont entre le passé, le présent et le futur, en donnant aux artistes les moyens de créer et en transmettant ces savoirs. Votre générosité est le moteur de cette mission vitale.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Choisissez votre mode de soutien -->
    <section id="choose-support-section" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4">Choisissez le mode de soutien qui vous correspond</h2>
            <p class="lead mb-5">Que vous soyez un donateur occasionnel ou un soutien régulier, chaque contribution est précieuse pour notre mission. Découvrez nos options :</p>
            <div class="row justify-content-center">
                <!-- Carte de don 1: 30€ -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm donation-option" data-amount="30">
                        <h3 class="h4 card-title">Soutien de base</h3>
                        <p class="display-6 font-weight-bold">30€</p>
                        <p class="card-text">Finance du matériel pour un artiste. <br><em>Un petit geste, un grand impact !</em></p>
                        <button class="btn btn-outline-primary mt-auto select-donation-btn"><i class="fas fa-lock mr-2"></i>Choisir ce don</button>
                    </div>
                </div>
                <!-- Carte de don 2: 60€ (Populaire) -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-lg donation-option popular-option" data-amount="60">
                        <span class="badge badge-warning popular-badge">Populaire</span>
                        <h3 class="h4 card-title">Soutien régulier</h3>
                        <p class="display-6 font-weight-bold">60€</p>
                        <p class="card-text">Permet d'organiser un atelier pour 10 enfants. <br><em>Notre option la plus choisie pour un soutien durable !</em></p>
                        <button class="btn btn-primary mt-auto select-donation-btn"><i class="fas fa-lock mr-2"></i>Choisir ce don</button>
                    </div>
                </div>
                <!-- Carte de don 3: 120€ -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm donation-option" data-amount="120">
                        <h3 class="h4 card-title">Soutien majeur</h3>
                        <p class="display-6 font-weight-bold">120€</p>
                        <p class="card-text">Contribue au financement d'une exposition complète. <br><em>Devenez un acteur majeur de la promotion culturelle !</em></p>
                        <button class="btn btn-outline-primary mt-auto select-donation-btn"><i class="fas fa-lock mr-2"></i>Choisir ce don</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Formulaire de don personnalisé -->
    <section id="donation-form-section" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card p-5 shadow">
                        <h2 class="text-center mb-4">Ou définissez un montant personnalisé</h2>
                        <p class="text-center lead mb-4">Votre générosité n'a pas de limites. Entrez le montant que vous souhaitez offrir :</p>
                        <form id="custom-donation-form">
                            <div class="form-group row">
                                <label for="currency-select" class="col-sm-3 col-form-label">Devise :</label>
                                <div class="col-sm-9">
                                    <select class="form-control" id="currency-select">
                                        <option value="EUR">Euros (€)</option>
                                        <option value="XAF">FCFA</option>
                                        <option value="USD">Dollars ($)</option>
                                        <option value="RUB">Roubles (₽)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="donation-amount" class="col-sm-3 col-form-label">Montant du don (<span id="currency-symbol">€</span>) :</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control" id="donation-amount" value="30" min="30" step="1" required>
                                    <small id="amount-help" class="form-text text-muted">Le montant minimum est de <span id="min-amount">30</span> <span id="min-currency-symbol">€</span>.</small>
                                </div>
                            </div>
                            <div class="form-group form-check mt-3">
                                <input type="checkbox" class="form-check-input" id="monthly-donation">
                                <label class="form-check-label" for="monthly-donation"><i class="fas fa-sync-alt mr-2 text-primary"></i>Je souhaite donner ce montant chaque mois <span class="text-muted">(Recommandé pour un impact durable)</span></label>
                                <small id="monthly-help" class="form-text text-muted d-none">Votre soutien régulier nous aide à planifier nos actions sur le long terme.</small>
                            </div>
                            <div class="text-center mt-5">
                                <button type="submit" class="btn btn-success btn-lg custom-payment-btn"><i class="fas fa-lock mr-2"></i>Procéder au paiement sécurisé</button>
                                <p class="small text-muted mt-2">Vos informations de paiement sont cryptées et sécurisées.</p>
                                <div class="payment-logos mt-3">
                                    <!-- Logos de paiement (ajuster les chemins d'images) -->
                                    <img src="images/visa.png" alt="Visa" width="50" class="mr-2">
                                    <img src="images/mastercard.png" alt="MasterCard" width="50" class="mr-2">
                                    <img src="images/paypal.png" alt="PayPal" width="50">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Transparence et confiance -->
    <section id="transparency-section" class="py-5 bg-light text-center">
        <div class="container">
            <h3 class="mb-4">Notre engagement envers la transparence</h3>
            <p class="lead mb-4">L'ACARAD s'engage à une gestion rigoureuse et transparente de vos dons. Chaque euro est alloué directement à nos programmes et initiatives. Pour en savoir plus sur l'utilisation de vos fonds, consultez notre rapport annuel.</p>
            <p>
                <a href="/rapport-annuel.pdf" target="_blank" class="btn btn-outline-secondary mr-3"><i class="fas fa-file-alt mr-2"></i>Voir le rapport annuel</a>
                <a href="/a-propos.php" class="btn btn-outline-secondary"><i class="fas fa-users mr-2"></i>Qui sommes-nous ?</a>
            </p>
            <p class="small text-muted mt-3">Consultez notre <a href="/politique-confidentialite.php" class="text-muted">politique de confidentialité</a>.</p>
        </div>
    </section>

<?php
// Inclure le fichier de pied de page (footer.php)
// Cela pourrait contenir la fermeture de <body>, les scripts JS, etc.
include_once('includes/footer.php');
?>