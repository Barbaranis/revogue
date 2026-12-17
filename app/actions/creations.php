<?php
// Brouillons modifiables, envoi pour contrôle, retour de correction, validation publique.
function action_creation(string $a): void {
    $v=garde($a==='examiner_creation'?[3,4]:[2]); $uid=(int)$v['id']; $id=entier('id');
    if($a==='examiner_creation') {
        transaction(function()use($id){
            $c=q('SELECT * FROM creations WHERE id=? FOR UPDATE',[$id])->fetch(); verifier($c && $c['statut']==='soumise','Création non disponible pour validation.');
            verifier(in_array(post('decision'),['valider','corriger'],true),'Décision invalide.'); $ok=post('decision')==='valider'; $note=$ok?null:champ('commentaire',500);
            q('UPDATE creations SET statut=?,commentaire=? WHERE id=?',[$ok?'validee':'correction',$note,$id]);
            if($ok) q("UPDATE dons SET statut='transforme' WHERE id=? AND statut='recupere'",[$c['don_id']]);
            notification((int)$c['designer_id'],'Création #'.$id,$ok?'Votre création est validée et visible dans la galerie.':'Modifications demandées : '.$note); audit('Examen création #'.$id);
        }); flash('Décision enregistrée.'); go('admin');
    }
    $nom=champ('nom'); $desc=champ('description',2000); $mat=champ('matiere',100); $soumettre=post('mode')==='soumettre'; $nouveaux=[]; $anciens=[];
    try {
        transaction(function()use($id,$uid,$nom,$desc,$mat,$soumettre,&$nouveaux,&$anciens){
            $d=q('SELECT * FROM dons WHERE id=? FOR UPDATE',[$id])->fetch(); verifier($d && $d['statut']==='recupere' && (int)$d['designer_id']===$uid,'Il faut avoir récupéré ce lot.');
            $c=q('SELECT * FROM creations WHERE don_id=? FOR UPDATE',[$id])->fetch(); verifier(!$c || ((int)$c['designer_id']===$uid && in_array($c['statut'],['brouillon','correction'],true)),'Création non modifiable.');
            $photos=[]; foreach(['avant','apres'] as $vue){ $old=$c['photo_'.$vue]??null; $new=photo_upload('photo_'.$vue); if($new){$nouveaux[]=$new;if($old)$anciens[]=$old;} $photos[]=$new??$old; }
            verifier(!$soumettre || ($photos[0] && $photos[1]),'Les deux photos sont obligatoires pour soumettre.');
            $etat=$soumettre?'soumise':($c && $c['statut']==='correction'?'correction':'brouillon');
            if($c) q('UPDATE creations SET nom=?,description=?,matiere=?,photo_avant=?,photo_apres=?,statut=? WHERE id=?',[$nom,$desc,$mat,$photos[0],$photos[1],$etat,$c['id']]);
            else q('INSERT INTO creations(don_id,designer_id,nom,description,matiere,photo_avant,photo_apres,statut) VALUES (?,?,?,?,?,?,?,?)',[$id,$uid,$nom,$desc,$mat,$photos[0],$photos[1],$etat]);
        });
    } catch(Throwable $x){foreach($nouveaux as $n)@unlink(dossier_photos().'/'.$n);throw $x;}
    foreach($anciens as $n)if(preg_match('/^[a-f0-9]{48}\.(jpg|png|webp)$/D',$n))@unlink(dossier_photos().'/'.$n);
    flash($soumettre?'Création soumise pour validation.':'Travail enregistré.'); go('designer');
}
