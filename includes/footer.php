<footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
        <div class="row">
            <!-- Colonne Navigation -->
            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">Navigation</h5>
                <p><a href="/" class="text-white text-decoration-none">Accueil</a></p>
                <p><a href="objectifs" class="text-white text-decoration-none">Objectifs</a></p>
                <p><a href="missions" class="text-white text-decoration-none">Missions</a></p>
                <p><a href="activites" class="text-white text-decoration-none">Activités</a></p>
                <p><a href="perspectives" class="text-white text-decoration-none">Perspectives</a></p>
                <p><a href="dons" class="text-white text-decoration-none">Nous soutenir</a></p>
                <p><a href="contact" class="text-white text-decoration-none">Contact</a></p>
            </div>

            <!-- Colonne Contactez-nous et Réseaux Sociaux -->
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">Contactez-nous</h5>
                <p><i class="bi bi-house-door-fill me-2"></i> 123 Rue de l'Afrique, 75001 Paris, France</p>
                <p><i class="bi bi-envelope-fill me-2"></i> info@acarad.org</p>
                <p><i class="bi bi-telephone-fill me-2"></i> +33 1 23 45 67 89</p>
                
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary mt-4">Suivez-nous</h5>
                <div class="social-icons">
                    <a href="https://facebook.com/acarad" target="_blank" class="text-white me-3"><i class="bi bi-facebook fs-4"></i></a>
                    <a href="https://instagram.com/acarad" target="_blank" class="text-white me-3"><i class="bi bi-instagram fs-4"></i></a>
                    <a href="https://wa.me/33123456789" target="_blank" class="text-white me-3"><i class="bi bi-whatsapp fs-4"></i></a>
                    <a href="https://youtube.com/acarad" target="_blank" class="text-white"><i class="bi bi-youtube fs-4"></i></a>
                </div>
            </div>

            <!-- Colonne Mentions Légales -->
            <div class="col-md-5 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">Mentions Légales</h5>
                <p>
                    ACARAD est une association à but non lucratif dédiée à la promotion des cultures africaines.
                    Tous droits réservés. <br>
                    <a href="mentions-legales" class="text-white text-decoration-none">Lire nos mentions légales complètes</a>
                    <br>
                    <a href="politique-confidentialite" class="text-white text-decoration-none">Politique de confidentialité</a>
                </p>
            </div>
        </div>

        <hr class="my-3 bg-secondary">

        <div class="row align-items-center">
            <div class="col-md-7 col-lg-8">
                <p class="text-center text-md-start">© <?php echo date("Y"); ?> ACARAD. Tous droits réservés.</p>
            </div>
            <div class="col-md-5 col-lg-4 text-center text-md-end">
                <!-- Lien de retour vers le haut de la page -->
                <a href="#" class="btn btn-outline-primary btn-sm scroll-to-top" title="Retour en haut de page">
                    <i class="bi bi-arrow-up-circle-fill me-1"></i> Haut de page
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS Bundle (popper inclus) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Votre propre script JS -->
<script src="assets/js/main.js"></script>

<!-- Script pour le lien "Retour en haut de page" -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var scrollButton = document.querySelector(".scroll-to-top");

        window.addEventListener("scroll", function() {
            if (window.scrollY > 200) { // Affiche le bouton après 200px de défilement
                scrollButton.style.display = "inline-flex";
            } else {
                scrollButton.style.display = "none";
            }
        });

        scrollButton.addEventListener("click", function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    });
</script>

</body>
</html>