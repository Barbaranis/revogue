-- Migration à exécuter sur la base existante, sans supprimer les données.
USE revogue_final;
CREATE TABLE IF NOT EXISTS designer_don (
    don_id INT NOT NULL,
    designer_id INT NOT NULL,
    decision ENUM('accepte', 'refuse') NOT NULL,
    date_decision TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (don_id, designer_id),
    FOREIGN KEY (don_id) REFERENCES don(id),
    FOREIGN KEY (designer_id) REFERENCES utilisateur(id)
) ENGINE=InnoDB;
