// Affichage conditionnel et estimation uniquement visuelle.
(() => {
 const root = document.querySelector('.rv-checkout');
 if (!root) return;
 const modes = root.querySelectorAll('input[name="reception"]');
 if (!modes.length) return;
 const frais = {domicile:599,relais:399,magasin:0};
 const euros = n => new Intl.NumberFormat('fr-FR',{style:'currency',currency:'EUR'}).format(n/100);
 function actualiser(){
  const mode = root.querySelector('input[name="reception"]:checked').value;
  root.querySelectorAll('[data-ck-mode]').forEach(bloc=>{
   const actif = bloc.dataset.ckMode === mode;
   bloc.hidden = !actif;
   bloc.querySelectorAll('input,select,textarea').forEach(champ=>{champ.disabled=!actif;champ.required=actif;});
  });
  root.querySelector('#ck-frais').textContent = frais[mode] ? euros(frais[mode]) : 'Gratuit';
  root.querySelector('#ck-total').textContent = euros(Number(root.dataset.total)+frais[mode]);
 }
 modes.forEach(mode=>mode.addEventListener('change',actualiser));
 actualiser();
})();
