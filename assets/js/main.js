/*
 * Fichier : main.js
 * Chemin : acarad-website/assets/js/main.js
 * Description : Scripts JavaScript personnalisés pour le site ACARAD.
 *
 * Ce script utilise jQuery (assurez-vous qu'il est inclus dans votre footer.php).
 */

$(document).ready(function() {
    // --- Configuration des devises et taux de change ---
    const minEuroAmount = 30; // Montant minimum en Euros
    const exchangeRates = {
        'EUR': 1,
        'XAF': 655.957, // Taux fixe du FCFA par rapport à l'Euro
        'USD': 1.08,    // Exemple de taux (à mettre à jour ou à obtenir via une API)
        'RUB': 90.00    // Exemple de taux (à mettre à jour ou à obtenir via une API)
    };
    const currencySymbols = {
        'EUR': '€',
        'XAF': 'FCFA',
        'USD': '$',
        'RUB': '₽'
    };

    // --- Fonction pour mettre à jour l'affichage de la devise et du montant minimum ---
    function updateCurrencyDisplay() {
        const selectedCurrency = $('#currency-select').val();
        const rate = exchangeRates[selectedCurrency];
        const minAmountInSelectedCurrency = (minEuroAmount * rate);

        // Ajuster le montant minimum et l'arrondir si nécessaire (ex: pour FCFA)
        let formattedMinAmount;
        if (selectedCurrency === 'XAF') {
            formattedMinAmount = Math.round(minAmountInSelectedCurrency); // Arrondir le FCFA
        } else {
            formattedMinAmount = minAmountInSelectedCurrency.toFixed(0); // Pas de décimales pour les montants minimums
        }


        $('#currency-symbol').text(currencySymbols[selectedCurrency]);
        $('#min-currency-symbol').text(currencySymbols[selectedCurrency]);
        $('#min-amount').text(formattedMinAmount);
        $('#donation-amount').attr('min', formattedMinAmount);

        // Si la valeur actuelle du champ de don est inférieure au nouveau minimum, ajuster
        if (parseFloat($('#donation-amount').val()) < parseFloat(formattedMinAmount)) {
            $('#donation-amount').val(formattedMinAmount);
        }
    }

    // --- Initialisation de l'affichage de la devise au chargement de la page ---
    if ($('#currency-select').length) { // S'assurer que le sélecteur existe sur la page
        updateCurrencyDisplay();
    }

    // --- Gestion du changement de devise ---
    $('#currency-select').on('change', function() {
        updateCurrencyDisplay();
    });

    // --- Gestion de la sélection des cartes de don ---
    $('.select-donation-btn').on('click', function() {
        const amount = $(this).closest('.donation-option').data('amount'); // Montant en EUR
        const selectedCurrency = $('#currency-select').val();
        const rate = exchangeRates[selectedCurrency];
        let convertedAmount = (amount * rate);

        // Arrondir si c'est du FCFA
        if (selectedCurrency === 'XAF') {
            convertedAmount = Math.round(convertedAmount);
        } else {
            convertedAmount = convertedAmount.toFixed(0);
        }

        $('#donation-amount').val(convertedAmount);

        // Scroll vers le formulaire de don
        $('html, body').animate({
            scrollTop: $('#donation-form-section').offset().top - 20 // -20 pour un petit décalage visuel
        }, 800);
    });

    // --- Afficher/masquer le message du don mensuel ---
    $('#monthly-donation').on('change', function() {
        if ($(this).is(':checked')) {
            $('#monthly-help').removeClass('d-none');
        } else {
            $('#monthly-help').addClass('d-none');
        }
    });

    // --- Gestion de la soumission du formulaire de don personnalisé ---
    $('#custom-donation-form').on('submit', function(e) {
        e.preventDefault(); // Empêche la soumission HTML classique du formulaire

        const amount = parseFloat($('#donation-amount').val());
        const currency = $('#currency-select').val();
        const isMonthly = $('#monthly-donation').is(':checked');
        const minAmountForSelectedCurrency = parseFloat($('#donation-amount').attr('min'));

        // Validation côté client
        if (isNaN(amount) || amount < minAmountForSelectedCurrency) {
            alert('Veuillez entrer un montant valide, supérieur ou égal au minimum de ' + minAmountForSelectedCurrency + ' ' + currencySymbols[currency] + '.');
            return;
        }

        // --- Appel AJAX pour initier le processus de paiement côté serveur ---
        // C'est ici que vous enverriez les données à 'process_payment.php'
        $.ajax({
            url: 'process_payment.php', // Le script PHP qui va initier le paiement
            method: 'POST',
            data: {
                amount: amount,
                currency: currency,
                isMonthly: isMonthly
            },
            beforeSend: function() {
                // Désactiver le bouton et montrer un loader
                $('.custom-payment-btn').attr('disabled', true).text('Traitement...');
            },
            success: function(response) {
                // Exemple de réponse attendue de process_payment.php:
                // { success: true, clientSecret: "pi_..." } pour Stripe
                // { success: true, redirectUrl: "https://paypal.com/..." } pour PayPal
                // { success: false, error: "..." } en cas d'erreur
                
                if (response.success) {
                    if (response.clientSecret) {
                        // Utilisation du clientSecret pour Stripe.js
                        // (Nécessite le SDK Stripe.js inclus dans le header/footer)
                        // Exemple: stripe.confirmCardPayment(response.clientSecret, { /* ... */ });
                        alert('Paiement initié avec succès ! Redirection vers la confirmation Stripe...');
                        // Pour une intégration complète de Stripe, vous devrez utiliser leurs éléments pour collecter la carte
                        // et confirmer le PaymentIntent ici.
                        // window.location.href = 'confirmation_page.php?payment_intent=' + response.clientSecret; // ou gérer la confirmation via Stripe.js
                    } else if (response.redirectUrl) {
                        // Redirection vers une plateforme externe (ex: PayPal)
                        window.location.href = response.redirectUrl;
                    } else {
                        // Cas générique de succès
                        alert('Votre don a été reçu avec succès ! Merci.');
                        window.location.href = 'confirmation.php'; // Rediriger vers une page de confirmation
                    }
                } else {
                    alert('Erreur lors de l\'initiation du paiement : ' + (response.error || 'Erreur inconnue.'));
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Une erreur de communication est survenue : ' + textStatus);
                console.error('AJAX Error:', textStatus, errorThrown, jqXHR.responseText);
            },
            complete: function() {
                // Réactiver le bouton après la requête
                $('.custom-payment-btn').attr('disabled', false).html('<i class="fas fa-lock mr-2"></i>Procéder au paiement sécurisé');
            }
        });
    });

    // --- Animation du bouton CTA principal de la section héro ---
    $('.custom-cta-btn').on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: $($(this).attr('href')).offset().top - 20
        }, 800);
    });

    // --- Animation du clic sur la flèche de défilement ---
    $('.scroll-down-arrow a').on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: $($(this).attr('href')).offset().top - 20
        }, 800);
    });
});