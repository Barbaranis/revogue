/* REVOGUE — filtres et pagination de l'administration.
 * Les données sont déjà chargées par PHP. Ce script ne fait aucun appel
 * réseau et ne change jamais les formulaires POST, les rôles ou les stocks.
 */
(() => {
    'use strict';
    const dashboard = document.querySelector('.rv-admin');
    if (!dashboard) return;

    // Recherche insensible aux accents et aux majuscules.
    const normaliser = valeur => String(valeur ?? '').normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('fr').trim();
    const comparer = new Intl.Collator('fr', { sensitivity: 'base', numeric: true });

    // Chaque groupe possède son propre état : aucune interférence entre les listes.
    const groupes = new Map();
    function initialiser(groupe) {
        const liste = groupe.querySelector('[data-rv-list]');
        const controls = groupe.querySelector('[data-rv-controls]');
        if (!liste || !controls) return;
        const items = Array.from(liste.children).filter(el => el.hasAttribute('data-rv-item'));
        const recherche = controls.querySelector('[data-rv-search]');
        const filtres = [...controls.querySelectorAll('[data-rv-filter]')];
        const bornes = [...controls.querySelectorAll('[data-rv-range]')];
        const tri = controls.querySelector('[data-rv-sort]');
        const taille = groupe.querySelector('[data-rv-size]');
        const compteur = groupe.querySelector('[data-rv-count]');
        const vide = groupe.querySelector('[data-rv-empty]');
        const pagination = groupe.querySelector('[data-rv-pagination]');
        const precedent = groupe.querySelector('[data-rv-prev]');
        const suivant = groupe.querySelector('[data-rv-next]');
        const pageLabel = groupe.querySelector('[data-rv-page]');
        let page = 1;

        // Les choix correspondent uniquement aux données réellement existantes.
        for (const select of filtres) {
            const cle = select.dataset.rvFilter;
            const valeurs = [...new Set(items.map(item => item.dataset[cle]).filter(Boolean))].sort(comparer.compare);
            for (const valeur of valeurs) {
                const option = document.createElement('option');
                option.value = valeur;
                option.textContent = valeur;
                select.append(option);
            }
            select.disabled = valeurs.length === 0;
        }

        function correspond(item) {
            const texte = normaliser([item.dataset.search, item.dataset.nom,
                ...filtres.map(select => item.dataset[select.dataset.rvFilter])].join(' '));
            const mots = normaliser(recherche?.value).split(/\s+/).filter(Boolean);
            // Une recherche comme #11 cible un numéro exact et non 111.
            if (!mots.every(mot => {
                if (/^#\d+$/.test(mot)) {
                    return item.dataset.id === mot.slice(1) ||
                        new RegExp(mot + '(?!\\d)').test(texte);
                }
                return texte.includes(mot);
            })) return false;
            if (!filtres.every(select => !select.value || item.dataset[select.dataset.rvFilter] === select.value)) return false;
            return bornes.every(champ => {
                if (champ.value === '') return true;
                switch (champ.dataset.rvRange) {
                    // Les prix de la base sont en centimes ; les filtres sont en euros.
                    case 'prix-min': return Number(item.dataset.prix) >= Math.round(Number(champ.value) * 100);
                    case 'prix-max': return Number(item.dataset.prix) <= Math.round(Number(champ.value) * 100);
                    case 'date-debut': return !!item.dataset.date && item.dataset.date >= champ.value;
                    case 'date-fin': return !!item.dataset.date && item.dataset.date <= champ.value;
                    default: return true;
                }
            });
        }

        function afficher() {
            const resultats = items.filter(correspond);
            const [cle, sens] = (tri?.value || 'initial').split('-');
            if (cle !== 'initial') {
                const direction = sens === 'desc' ? -1 : 1;
                resultats.sort((a, b) => direction * (cle === 'nom'
                    ? comparer.compare(a.dataset[cle] || '', b.dataset[cle] || '')
                    : Number(a.dataset[cle] || 0) - Number(b.dataset[cle] || 0)));
            }
            const total = resultats.length;
            const parPage = taille?.value === 'all' ? Math.max(total, 1) : Number(taille?.value || 12);
            const nbPages = Math.max(1, Math.ceil(total / parPage));
            page = Math.max(1, Math.min(page, nbPages));
            const debut = (page - 1) * parPage;
            const visibles = resultats.slice(debut, debut + parPage);
            const ensemble = new Set(visibles);

            // Cache seulement les fiches ; conserve la saisie des formulaires.
            // Le déplacement est effectué uniquement si l'ordre change.
            const correspondants = new Set(resultats);
            const ordre = [...resultats, ...items.filter(item => !correspondants.has(item))];
            if (ordre.some((item, index) => liste.children[index] !== item)) {
                for (const item of ordre) liste.append(item);
            }
            for (const item of items) item.hidden = !ensemble.has(item);

            if (compteur) compteur.textContent = total
                ? (debut + 1) + '–' + (debut + visibles.length) + ' sur ' + total + ' résultat(s)' + (total !== items.length ? ' · ' + items.length + ' au total' : '')
                : '0 résultat sur ' + items.length;
            if (vide) vide.hidden = total !== 0;
            if (pagination) pagination.hidden = nbPages <= 1;
            if (pageLabel) pageLabel.textContent = 'Page ' + page + ' / ' + nbPages;
            if (precedent) precedent.disabled = page <= 1;
            if (suivant) suivant.disabled = page >= nbPages;
        }

        function actualiser() { page = 1; afficher(); }
        recherche?.addEventListener('input', actualiser);
        for (const champ of [...filtres, ...bornes, tri, taille].filter(Boolean)) {
            champ.addEventListener('change', actualiser);
            if (champ.matches('input[type="number"]')) champ.addEventListener('input', actualiser);
        }
        controls.querySelector('[data-rv-reset]')?.addEventListener('click', () => {
            if (recherche) recherche.value = '';
            for (const champ of [...filtres, ...bornes]) champ.value = '';
            if (tri) tri.value = 'initial';
            actualiser();
        });
        precedent?.addEventListener('click', () => { page--; afficher(); });
        suivant?.addEventListener('click', () => { page++; afficher(); });
        controls.hidden = false;
        const info = groupe.querySelector('[data-rv-info]');
        if (info) info.hidden = false;
        groupes.set(groupe, { filtres, actualiser });
        afficher();
    }

    dashboard.querySelectorAll('[data-rv-group]').forEach(initialiser);

    // Les raccourcis du tableau de bord ouvrent la rubrique avec le bon statut.
    dashboard.querySelectorAll('[data-rv-shortcut]').forEach(lien => {
        lien.addEventListener('click', () => {
            const section = document.getElementById(lien.hash.slice(1));
            const groupe = section?.querySelector('[data-rv-group]');
            const donnees = groupes.get(groupe);
            const filtre = donnees?.filtres.find(el => el.dataset.rvFilter === 'statut');
            if (filtre) {
                groupe.querySelector('[data-rv-reset]')?.click();
                // Si aucun élément n'a ce statut, sélectionner un choix vide de résultats.
                if (![...filtre.options].some(option => option.value === lien.dataset.rvShortcut)) {
                    const option = new Option(lien.dataset.rvShortcut, lien.dataset.rvShortcut);
                    filtre.add(option);
                    filtre.disabled = false;
                }
                filtre.value = lien.dataset.rvShortcut;
                donnees.actualiser();
            }
        });
    });

    // Ajoute un lien de navigation actif en fonction de la rubrique choisie.
    const liens = [...dashboard.querySelectorAll('.rv-admin-sidebar nav a')];
    function navActive() {
        const hash = location.hash || '#pilotage';
        for (const lien of liens) {
            if (lien.hash === hash) lien.setAttribute('aria-current', 'location');
            else lien.removeAttribute('aria-current');
        }
    }
    window.addEventListener('hashchange', navActive);
    navActive();

    // Les illustrations de dons sont décoratives : ne pas afficher d'image cassée.
    dashboard.querySelectorAll('img[data-rv-decoration]').forEach(img => {
        const cacher = () => { img.hidden = true; };
        img.addEventListener('error', cacher);
        if (img.complete && !img.naturalWidth) cacher();
    });
})();
