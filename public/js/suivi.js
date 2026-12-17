const copieLienSuivi = document.getElementById('copieLienSuivi');
const copierLienSuivi = document.getElementById('copierLienSuivi');
const etatCopieLienSuivi = document.getElementById('etatCopieLienSuivi');

if (copieLienSuivi && navigator.clipboard) {
    copieLienSuivi.hidden = false;

    copierLienSuivi.addEventListener('click', async () => {
        etatCopieLienSuivi.textContent = '';

        try {
            await navigator.clipboard.writeText(window.location.href);
            etatCopieLienSuivi.textContent = 'Lien copié';
        } catch {
            etatCopieLienSuivi.textContent = 'Copie impossible. Copiez l’adresse depuis la barre du navigateur.';
        }
    });
}
