


ALTER TABLE designer_don
    ADD COLUMN retrait_statut ENUM('reserve','recupere') NOT NULL DEFAULT 'reserve',
    ADD COLUMN date_retrait DATETIME NULL;

ALTER TABLE creation
    ADD COLUMN photo_avant VARCHAR(255) NULL,
    ADD COLUMN photo_apres VARCHAR(255) NULL;

-- Les dons déjà transformés ont nécessairement quitté le stock de l'atelier.
UPDATE designer_don dd
SET dd.retrait_statut = 'recupere'
WHERE dd.decision = 'accepte'
AND EXISTS (SELECT 1 FROM transformer t WHERE t.don_id = dd.don_id);
