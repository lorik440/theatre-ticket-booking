USE teatri;
ALTER TABLE perdoruesit
    ADD COLUMN IF NOT EXISTS emri_perdoruesit VARCHAR(32) NULL AFTER emri_plote,
    ADD UNIQUE INDEX IF NOT EXISTS username_unique (emri_perdoruesit);
