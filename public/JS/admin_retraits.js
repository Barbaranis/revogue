/* Filtres et confirmations : aucune validation métier n'est déléguée au navigateur. */
(() => {
 const zone=document.querySelector('.ra-dons'); if(!zone)return;
 const recherche=zone.querySelector('#ra-don-recherche'), statut=zone.querySelector('#ra-don-statut');
 const cartes=[...zone.querySelectorAll('.ra-don-card')], compte=zone.querySelector('#ra-don-resultats'), vide=zone.querySelector('#ra-don-vide');
 const boutons=[...zone.querySelectorAll('[data-filtre-don]')];
 const normaliser=s=>String(s||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();
 function filtrer(){let n=0; for(const c of cartes){c.hidden=!(normaliser(c.dataset.recherche).includes(normaliser(recherche.value))&&(!statut.value||c.dataset.statut===statut.value));if(!c.hidden)n++;} compte.textContent=`${n} don(s)`;vide.hidden=n!==0; boutons.forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.filtreDon===statut.value)));}
 recherche.addEventListener('input',filtrer);statut.addEventListener('change',filtrer);
 boutons.forEach(b=>b.addEventListener('click',()=>{statut.value=b.dataset.filtreDon;filtrer();}));
 zone.querySelector('#ra-don-reset').addEventListener('click',()=>{recherche.value='';statut.value='';filtrer();});
 zone.addEventListener('input',e=>{if(e.target.matches('.ra-reference'))e.target.value=e.target.value.toUpperCase();});
 zone.addEventListener('submit',e=>{const action=e.target.querySelector('input[name="action"]')?.value; const message=action==='retrait_don'?'Confirmez-vous avoir physiquement remis ce lot au designer ?':action==='liberer_reservation'?'Libérer ce lot et invalider la référence de retrait ?':null;if(message&&!window.confirm(message))e.preventDefault();});
 filtrer();
})();
