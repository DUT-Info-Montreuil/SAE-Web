PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS specialite (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS photographe (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    prenom TEXT NOT NULL,
    nom TEXT NOT NULL,
    ville TEXT NOT NULL,
    presentation TEXT NOT NULL,
    id_specialite INTEGER NOT NULL REFERENCES specialite(id),
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0, 1))
);

CREATE TABLE IF NOT EXISTS utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_photographe INTEGER NOT NULL UNIQUE REFERENCES photographe(id),
    email TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL,
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0, 1))
);

CREATE TABLE IF NOT EXISTS photo (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_photographe INTEGER NOT NULL REFERENCES photographe(id),
    fichier TEXT NOT NULL,
    legende TEXT NOT NULL,
    ordre INTEGER NOT NULL DEFAULT 0,
    demonstration INTEGER NOT NULL DEFAULT 0 CHECK (demonstration IN (0, 1))
);

CREATE TABLE IF NOT EXISTS pack (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_photographe INTEGER NOT NULL REFERENCES photographe(id),
    nom TEXT NOT NULL,
    description TEXT NOT NULL,
    prix_centimes INTEGER NOT NULL CHECK (prix_centimes > 0),
    duree_minutes INTEGER NOT NULL CHECK (duree_minutes BETWEEN 30 AND 720 AND duree_minutes % 30 = 0),
    nombre_photos INTEGER NOT NULL CHECK (nombre_photos > 0),
    delai_jours INTEGER NOT NULL CHECK (delai_jours > 0),
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0, 1)),
    UNIQUE (id, id_photographe)
);

CREATE TABLE IF NOT EXISTS disponibilite (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_photographe INTEGER NOT NULL REFERENCES photographe(id),
    debut TEXT NOT NULL,
    fin TEXT NOT NULL,
    CHECK (debut < fin),
    UNIQUE (id_photographe, debut, fin)
);

CREATE TABLE IF NOT EXISTS blocage (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_photographe INTEGER NOT NULL REFERENCES photographe(id),
    debut TEXT NOT NULL,
    fin TEXT NOT NULL,
    motif TEXT NOT NULL DEFAULT '',
    CHECK (debut < fin)
);

CREATE TABLE IF NOT EXISTS reservation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_photographe INTEGER NOT NULL REFERENCES photographe(id),
    id_pack INTEGER NOT NULL,
    nom TEXT NOT NULL,
    email TEXT NOT NULL,
    telephone TEXT NOT NULL,
    details TEXT NOT NULL DEFAULT '',
    debut TEXT NOT NULL,
    fin TEXT NOT NULL,
    nom_pack_convenu TEXT NOT NULL,
    prix_convenu_centimes INTEGER NOT NULL CHECK (prix_convenu_centimes > 0),
    duree_convenue_minutes INTEGER NOT NULL CHECK (duree_convenue_minutes > 0),
    statut TEXT NOT NULL DEFAULT 'en_attente' CHECK (statut IN ('en_attente', 'acceptee', 'refusee')),
    date_demande TEXT NOT NULL,
    date_decision TEXT,
    suivi_hash TEXT NOT NULL UNIQUE,
    suivi_expiration TEXT NOT NULL,
    cle_envoi TEXT NOT NULL UNIQUE,
    CHECK (debut < fin),
    FOREIGN KEY (id_pack, id_photographe) REFERENCES pack(id, id_photographe)
);

CREATE TABLE IF NOT EXISTS notification (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_reservation INTEGER NOT NULL REFERENCES reservation(id),
    id_photographe INTEGER NOT NULL REFERENCES photographe(id),
    destinataire TEXT NOT NULL,
    objet TEXT NOT NULL,
    contenu TEXT NOT NULL,
    lien_suivi TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'prepare' CHECK (statut IN ('prepare', 'envoye', 'echec')),
    date_creation TEXT NOT NULL,
    date_envoi TEXT,
    erreur TEXT NOT NULL DEFAULT ''
);

CREATE INDEX IF NOT EXISTS reservation_planning ON reservation(id_photographe, statut, debut, fin);
CREATE INDEX IF NOT EXISTS disponibilite_planning ON disponibilite(id_photographe, debut, fin);
CREATE INDEX IF NOT EXISTS blocage_planning ON blocage(id_photographe, debut, fin);
