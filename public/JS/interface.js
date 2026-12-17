// REVOGUE — Interactions du menu, de la recherche et des modes de réception.
// Aucun traitement métier n'est effectué ici : les vérifications restent côté PHP.
const menu = document.querySelector('.rv-menu, .menu-toggle');
const nav = document.getElementById('navigation');
if (menu && nav) {
    const fermerMenu = () => { nav.classList.remove('ouvert', 'open'); menu.setAttribute('aria-expanded', 'false'); };
    menu.addEventListener('click', () => {
        const ouvert = nav.classList.toggle('ouvert');
        nav.classList.toggle('open', ouvert);
        menu.setAttribute('aria-expanded', String(ouvert));
    });
    nav.addEventListener('click', event => { if (event.target.closest('a')) fermerMenu(); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true') { fermerMenu(); menu.focus(); } });
}
// Afficher ou masquer le formulaire de recherche, sans recharger la page.
const recherche = document.getElementById('header-search');
const ouvrirRecherche = document.getElementById('search-toggle');
const fermerRecherche = document.getElementById('search-close');
if (recherche && ouvrirRecherche) {
    const afficher = ouvert => {
        recherche.hidden = !ouvert;
        ouvrirRecherche.setAttribute('aria-expanded', String(ouvert));
        if (ouvert) document.getElementById('header-search-input')?.focus();
        else ouvrirRecherche.focus();
    };
    ouvrirRecherche.addEventListener('click', () => afficher(recherche.hidden));
    fermerRecherche?.addEventListener('click', () => afficher(false));
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && !recherche.hidden) afficher(false); });
}
// Conserver la logique de réception du fichier d'origine.
const mode = document.querySelector('#reception');
if (mode) {
    const sync = () => document.querySelectorAll('[data-mode]').forEach(zone => {
        const actif = zone.dataset.mode === mode.value;
        zone.hidden = !actif;
        zone.querySelectorAll('input, textarea, select').forEach(el => { el.disabled = !actif; el.required = actif; });
    });
    mode.addEventListener('change', sync);
    sync();
}
