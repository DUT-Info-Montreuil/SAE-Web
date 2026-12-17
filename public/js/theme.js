(() => {
    const cleTheme = 'remember-theme';
    const page = document.documentElement;
    let theme = 'light';

    try {
        theme = localStorage.getItem(cleTheme) === 'dark' ? 'dark' : 'light';
    } catch {
        // Le stockage peut être désactivé dans le navigateur.
    }

    page.dataset.bsTheme = theme;

    document.addEventListener('DOMContentLoaded', () => {
        const bouton = document.getElementById('boutonTheme');
        const icone = document.getElementById('iconeTheme');

        if (!bouton || !icone) {
            return;
        }

        function afficherBouton() {
            const sombre = theme === 'dark';
            const libelle = sombre ? 'Passer en mode clair' : 'Passer en mode sombre';

            icone.textContent = sombre ? '☀︎' : '☾';
            bouton.setAttribute('aria-label', libelle);
            bouton.title = libelle;
        }

        afficherBouton();
        bouton.classList.remove('d-none');

        bouton.addEventListener('click', () => {
            theme = theme === 'dark' ? 'light' : 'dark';
            page.dataset.bsTheme = theme;
            afficherBouton();

            try {
                localStorage.setItem(cleTheme, theme);
            } catch {
                // Le bouton fonctionne encore sur la page en cours.
            }
        });
    });
})();
