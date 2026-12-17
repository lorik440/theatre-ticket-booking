USE teatri;

-- Një vlerësim për përdorues dhe pjesë, pavarësisht orarit.
CREATE TABLE IF NOT EXISTS vleresimet (
    pjesa_id INT NOT NULL,
    perdoruesi_id INT NOT NULL,
    yje TINYINT UNSIGNED NOT NULL CHECK (yje BETWEEN 1 AND 5),
    komenti VARCHAR(1000) NOT NULL DEFAULT '',
    data_ndryshimit TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (pjesa_id, perdoruesi_id),
    FOREIGN KEY (pjesa_id) REFERENCES pjeset(id) ON DELETE CASCADE,
    FOREIGN KEY (perdoruesi_id) REFERENCES perdoruesit(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
