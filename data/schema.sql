CREATE TABLE pack (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT NOT NULL,
    prix_centimes INTEGER NOT NULL CHECK (prix_centimes > 0),
    nombre_photos INTEGER NOT NULL CHECK (nombre_photos > 0),
    duree_minutes INTEGER NOT NULL DEFAULT 120 CHECK (duree_minutes = 120),
    delai_jours INTEGER NOT NULL CHECK (delai_jours > 0),
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0, 1))
);
