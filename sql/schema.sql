CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT,
    image TEXT
);
INSERT INTO categorie (nom, description, image) VALUES
    ('Femmes', 'Des pièces actuelles et faciles à porter au quotidien', 'assets/images/baner-right-image-01.jpg'),
    ('Hommes', 'Des coupes nettes et intemporelles pour toutes les occasions', 'assets/images/baner-right-image-02.jpg'),
    ('Enfants', 'Des tenues confortables et résistantes pour bouger librement', 'assets/images/baner-right-image-03.jpg');
