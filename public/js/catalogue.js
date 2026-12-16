$(function () {
    const formulaire = $('#filtrePhotographes');

    if (formulaire.length === 0) {
        return;
    }

    let requete = null;

    formulaire.on('submit', function (evenement) {
        evenement.preventDefault();

        if (requete) {
            requete.abort();
        }

        $('#etatCatalogue').text('Recherche en cours…');
        requete = $.ajax({
            url: 'ajax.php',
            method: 'GET',
            dataType: 'json',
            data: { module: 'catalogue', route: 'rechercher', specialite: $('#specialite').val() }
        });

        requete.done(function (donnees) {
            const liste = $('#listePhotographes').empty();

            donnees.photographes.forEach(function (photographe) {
                const colonne = $('<div>').addClass('col-md-6 col-lg-4');
                const carte = $('<article>').addClass('card h-100 border-0 shadow-sm');

                if (photographe.id_photo) {
                    $('<img>').addClass('photo-carte')
                        .attr('src', 'index.php?module=catalogue&route=photo&id=' + Number(photographe.id_photo))
                        .attr('alt', 'Exemple du portfolio de ' + photographe.prenom).appendTo(carte);
                }

                const contenu = $('<div>').addClass('card-body p-4 d-flex flex-column');
                $('<p>').addClass('surtitre text-success').text(photographe.specialite).appendTo(contenu);
                $('<h2>').addClass('h4').text(photographe.prenom + ' ' + photographe.nom).appendTo(contenu);
                $('<p>').addClass('text-body-secondary mb-4').text(photographe.ville).appendTo(contenu);
                $('<a>').addClass('btn btn-outline-dark mt-auto')
                    .attr('href', 'index.php?module=catalogue&route=fiche&id=' + Number(photographe.id))
                    .text('Découvrir son univers').appendTo(contenu);
                carte.append(contenu);
                liste.append(colonne.append(carte));
            });

            $('#etatCatalogue').text(donnees.photographes.length === 0 ? 'Aucun photographe ne correspond à cette spécialité.' : donnees.photographes.length + ' photographe(s)');
        });

        requete.fail(function (xhr, etat) {
            if (etat !== 'abort') {
                $('#etatCatalogue').text('La recherche a échoué. Rechargez la page pour réessayer.');
            }
        });
    });
});
