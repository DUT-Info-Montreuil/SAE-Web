$(function () {
    const formulaire = $('#choixDate');

    if (!formulaire.length) {
        return;
    }

    let requete;

    function chargerCreneaux(evenement) {
        if (evenement) {
            evenement.preventDefault();
        }

        if (requete) {
            requete.abort();
        }

        const date = $('#dateReservation').val();
        $('#debut').empty().append($('<option>').val('').text('Chargement…'));
        $('#envoyerReservation').prop('disabled', true);
        $('#etatCreneaux').text('Recherche des horaires disponibles…');

        requete = $.ajax({
            url: 'ajax.php',
            dataType: 'json',
            data: { module: 'reservation', route: 'creneaux', pack: $('#packReservation').val(), date: date }
        }).done(function (resultat) {
            $('#debut').empty().append($('<option>').val('').text('Choisir un horaire'));

            resultat.creneaux.forEach(function (creneau) {
                $('#debut').append($('<option>').val(creneau.debut).text(creneau.libelle));
            });

            $('#dateDemande').val(date);
            $('#envoyerReservation').prop('disabled', resultat.creneaux.length === 0);
            $('#etatCreneaux').text(resultat.creneaux.length + ' horaire(s) disponible(s).');
        }).fail(function (reponse, etat) {
            if (etat !== 'abort') {
                $('#etatCreneaux').text('Impossible de charger les horaires. Vérifiez la date ou rechargez la page.');
            }
        });
    }

    formulaire.on('submit', chargerCreneaux);
    $('#dateReservation').on('change', chargerCreneaux);
    $('#chargementHorairesManuel').addClass('d-none');
});
