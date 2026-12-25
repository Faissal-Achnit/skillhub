USE skillhub_db;

INSERT INTO formations (
    id,
    insitule_formation,
    description,
    categorie,
    nom_formateur,
    niveau,
    duree_heures,
    prix,
    date_debut,
    image,
    nombre_places,
    statut
)
VALUES
(1, 'HTML et CSS', 'Apprendre les bases du web', 'Développement Web', 'Ahmed Benali', 'Débutant', 30, 500.00, '2027-01-15', 'https://example.com/html.jpg', 20, 'Disponible'),

(2, 'JavaScript', 'Maitriser JavaScript', 'Développement Web', 'Youssef Alaoui', 'Intermédiaire', 40, 800.00, '2027-01-20', 'https://example.com/js.jpg', 15, 'Disponible'),

(3, 'React JS', 'Developper avec React', 'Développement Web', 'Sara Amrani', 'Avancé', 50, 1200.00, '2027-02-01', 'https://example.com/react.jpg', 12, 'Disponible'),

(4, 'UI UX Design', 'Principes du design UI UX', 'Design', 'Salma Idrissi', 'Débutant', 25, 600.00, '2027-02-05', 'https://example.com/uiux.jpg', 18, 'Disponible'),

(5, 'Photoshop', 'Maitriser Photoshop', 'Design', 'Omar Fassi', 'Intermédiaire', 35, 750.00, '2027-02-10', 'https://example.com/photoshop.jpg', 15, 'Complet'),

(6, 'Marketing Digital', 'Strategie marketing digitale', 'Marketing Digital', 'Nadia Karim', 'Débutant', 30, 650.00, '2027-02-15', 'https://example.com/marketing.jpg', 20, 'Disponible'),

(7, 'SEO Avance', 'Optimisation du referencement', 'Marketing Digital', 'Mehdi Tazi', 'Avancé', 20, 900.00, '2027-03-01', 'https://example.com/seo.jpg', 10, 'Disponible'),

(8, 'Data Analysis avec Python', 'Analyser les donnees avec Python', 'Data', 'Khalid Mansouri', 'Intermédiaire', 45, 1100.00, '2027-03-05', 'https://example.com/data.jpg', 15, 'Disponible'),

(9, 'Power BI', 'Creer des tableaux de bord', 'Data', 'Imane Berrada', 'Débutant', 30, 850.00, '2027-03-10', 'https://example.com/powerbi.jpg', 20, 'Annulé'),

(10, 'Gestion de Projet', 'Techniques de management', 'Management', 'Hicham Naciri', 'Avancé', 40, 1000.00, '2027-03-15', 'https://example.com/management.jpg', 12, 'Disponible');



UPDATE formations SET image = 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800' WHERE id = 1;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800' WHERE id = 2;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=800' WHERE id = 3;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800' WHERE id = 4;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1572044162444-ad60f128bdea?w=800' WHERE id = 5;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800' WHERE id = 6;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=800' WHERE id = 7;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800' WHERE id = 8;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1543286386-713bdd548da4?w=800' WHERE id = 9;

UPDATE formations SET image = 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800' WHERE id = 10;
