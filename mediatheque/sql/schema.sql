
drop database MyfirstP;
create database  MyfirstP;
use MyfirstP;

CREATE TABLE IF NOT EXISTS Ouvrages (
OuvrageID int primary key not null,
auteur varchar(50) not null,
Titre varchar(100) not null,
annee date  not null,
Isbn varchar(255) unique not null,
nombre_dexemplaires int null
CHECK (nombre_dexemplaires >= 0)

);
INSERT IGNORE INTO  Ouvrages
VALUES
(1, 'Robert C. Martin', 'Clean Code', '2008-01-01', 'TEST-001', 1),
(2, 'James Clear', 'Atomic Habits', '2018-01-01', 'TEST-002', 2),
(3, 'Antoine de Saint-Exupery', 'Le Petit Prince', '1943-01-01', 'TEST-003', 10),
(4, 'Victor Hugo', 'Les Miserables', '1862-01-01', 'TEST-004', 4),
(5, 'Albert Camus', 'L Etranger', '1942-01-01', 'TEST-005', 6),
(6, 'George Orwell', '1984', '1949-01-01', 'TEST-006', 3),
(7, 'George Orwell', 'Animal Farm', '1945-01-01', 'TEST-007', 7),
(8, 'Paulo Coelho', 'L Alchimiste', '1988-01-01', 'TEST-008', 5),
(9, 'Andrew Hunt', 'The Pragmatic Programmer', '1999-01-01', 'TEST-009', 4),
(10, 'Thomas H. Cormen et al.', 'Introduction to Algorithms', '1990-01-01', 'TEST-010', 2),
(11, 'Jon Duckett', 'HTML and CSS', '2011-01-01', 'TEST-011', 6),
(12, 'Marijn Haverbeke', 'Eloquent JavaScript', '2011-01-01', 'TEST-012', 5),
(13, 'Eric Matthes', 'Python Crash Course', '2015-01-01', 'TEST-013', 4),
(14, 'Stephen Hawking', 'A Brief History of Time', '1988-01-01', 'TEST-014', 3),
(15, 'Yuval Noah Harari', 'Sapiens', '2011-01-01', 'TEST-015', 8),
(16, 'Dale Carnegie', 'How to Win Friends', '1936-01-01', 'TEST-016', 6),
(17, 'Daniel Kahneman', 'Thinking Fast and Slow', '2011-01-01', 'TEST-017', 2),
(18, 'Jules Verne', 'Le Tour du monde en 80 jours', '1872-01-01', 'TEST-018', 5),
(19, 'Franz Kafka', 'La Metamorphose', '1915-01-01', 'TEST-019', 1),
(20, 'Sun Tzu', 'L Art de la guerre', '2000-01-01', 'TEST-020', 3);

CREATE TABLE IF NOT EXISTS Categories (
categoreID int primary key not null,
libelle varchar(50 ) not null ,
decription varchar(255)

);
INSERT IGNORE INTO  Categories
VALUES
(1, 'Informatique', 'Programmation et technologies'),
(2, 'Roman', 'Romans et litterature'),
(3, 'Science', 'Sciences et recherches scientifiques'),
(4, 'Developpement personnel', 'Productivite et psychologie'),
(5, 'Histoire et strategie', 'Histoire et strategies militaires');

CREATE TABLE IF NOT EXISTS Ouvrage_Categorie(
 Ouvrage_CategorieID int primary key not null ,
OuvrageID INT NOT NULL,
categoreID INT NOT NULL,

foreign key(OuvrageID) references Ouvrages(OuvrageID)
on delete cascade,
foreign key(categoreID) references Categories(categoreID) on delete cascade

);
INSERT IGNORE INTO Ouvrage_Categorie
VALUES
(7, 4, 2),
(8, 5, 2),
(9, 6, 2),
(10, 7, 2),
(11, 8, 2),
(12, 9, 1),
(13, 10, 1),
(14, 11, 1),
(15, 12, 1),
(16, 13, 1),
(17, 16, 4),
(18, 17, 4),
(19, 18, 2),
(20, 19, 2),
(21, 20, 5);

CREATE TABLE IF NOT EXISTS Adherents(
IDAdherent int primary key not  null,
nom varchar(50) not null,
prenenom varchar(50) not null,
phone char(10) not null ,
Email varchar(50) unique not null,
date_inscipition date,
status ENUM('active', 'suspended')  DEFAULT 'active' NOT NULL);

INSERT IGNORE INTO  Adherents
VALUES
(1, 'Alami', 'Mohamed', '0600000001', 'mohamed@example.com', '2026-01-10', 'active'),
(2, 'Amrani', 'Sara', '0600000002', 'sara@example.com', '2026-02-15', 'active'),
(3, 'Bennani', 'Youssef', '0600000003', 'youssef@example.com', '2026-03-20', 'suspended'),
(4, 'Idrissi', 'Fatima', '0600000004', 'fatima@example.com', '2026-04-12', 'active'),
(5, 'Alaoui', 'Hamza', '0600000005', 'hamza@example.com', '2026-05-05', 'active'),
(6, 'Tazi', 'Salma', '0600000006', 'salma@example.com', '2026-06-18', 'active'),
(7, 'Berrada', 'Omar', '0600000007', 'omar@example.com', '2026-07-22', 'suspended'),
(8, 'Mansouri', 'Imane', '0600000008', 'imane@example.com', '2026-08-10', 'active'),
(9, 'Fassi', 'Ayoub', '0600000009', 'ayoub@example.com', '2026-09-15', DEFAULT),
(10, 'Naciri', 'Khadija', '0600000010', 'khadija@example.com', '2026-10-20', DEFAULT);

CREATE TABLE IF NOT EXISTS Prets (

PretsID int primary key not null,
IDAdherent  int not null    ,
OuvrageID int  not null ,
foreign key(OuvrageID) references Ouvrages(OuvrageID) on delete RESTRICT ,
foreign key(IDAdherent) references Adherents(IDAdherent) on delete RESTRICT,
date_sortie date  not null ,
date_retour date not null,
date_retour_reelle date  null
);

INSERT IGNORE INTO  Prets
VALUES
(1, 1, 1, '2026-11-01', '2026-11-15', '2026-11-12'),
(2, 2, 2, '2026-11-05', '2026-11-19', '2026-11-22'),
(3, 4, 3, '2026-12-01', '2026-12-15', NULL),
(4, 5, 4, '2026-12-05', '2026-12-19', NULL),
(5, 6, 5, '2026-11-10', '2026-11-24', '2026-11-20'),
(6, 8, 6, '2026-11-15', '2026-11-29', NULL),
(7, 9, 7, '2026-12-10', '2026-12-24', NULL),
(8, 10, 8, '2026-12-12', '2026-12-26', NULL),
(9, 1, 9, '2026-11-20', '2026-12-04', '2026-12-06'),
(10, 2, 10, '2026-12-01', '2026-12-15', '2026-12-14'),
(11, 4, 1, '2026-12-10', '2026-12-24', NULL),
(12, 5, 2, '2026-11-25', '2026-12-09', NULL),
(13, 6, 3, '2026-12-02', '2026-12-16', '2026-12-15'),
(14, 8, 1, '2026-12-13', '2026-12-27', NULL),
(15, 9, 5, '2026-12-14', '2026-12-28', NULL);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    Pass VARCHAR(255) NOT NULL
);


SELECT * FROM Categories;
SELECT * FROM Ouvrage_Categorie;
SELECT * FROM Adherents;
SELECT * FROM Prets;
select * From Adherents where status = 'active';
select Titre from Ouvrages order by Titre asc;
select * from Ouvrages order by annee desc;

select * from Ouvrages limit 10;
select * from Ouvrages  limit 10 offset 10;
select * from Prets where date_retour_reelle >date_retour;
update  Adherents set  nom='nasser' where IDAdherent=1;
select Adherents.nom,Ouvrages.Titre  from Adherents inner join Prets  on Adherents.IDAdherent=Prets.IDAdherent inner join 
Ouvrages on Ouvrages.OuvrageID=Prets.OuvrageID;
select * ,Categories.libelle from Ouvrages inner join  Ouvrage_Categorie on Ouvrages.OuvrageID=Ouvrage_Categorie.OuvrageID
inner join Categories on Categories.categoreID=Ouvrage_Categorie.categoreID;
select Adherents.IDAdherent,Adherents.nom,Prets.date_sortie from  Adherents inner join Prets on Adherents.IDAdherent=Prets.IDAdherent;

select Ouvrages.Titre,Prets.PretsID,Prets.date_sortie from Ouvrages right join Prets on  Ouvrages.OuvrageID=Prets.OuvrageID;
select Ouvrages.Titre,Prets.PretsID,Prets.date_sortie from Prets right join Ouvrages on  Ouvrages.OuvrageID=Prets.OuvrageID;
select count(*) from Prets where date_retour_reelle is null;
select sum(Ouvrages.nombre_dexemplaires) from Ouvrages where  nombre_dexemplaires>5;
select auteur,round(avg(nombre_dexemplaires),0) from Ouvrages group by auteur having avg(nombre_dexemplaires)>5;
select auteur,sum(nombre_dexemplaires) from Ouvrages group by auteur;
