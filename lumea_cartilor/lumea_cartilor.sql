-- =============================================================
-- lumea_cartilor.sql
-- Baza de date pentru site-ul "Lumea Cărților"
-- Lucrarea de laborator Nr. 5 — PHP + MySQL
-- =============================================================

CREATE DATABASE IF NOT EXISTS lumea_cartilor
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE lumea_cartilor;

-- -------------------------------------------------------------
-- Tabela: autori
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS autori (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nume        VARCHAR(100) NOT NULL,
    ani_viata   VARCHAR(20)  DEFAULT '',
    bio         TEXT         DEFAULT '',
    bio_extra   TEXT         DEFAULT '',
    avatar_cls  VARCHAR(10)  DEFAULT 'a1',
    creat_la    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------------
-- Tabela: carti
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS carti (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titlu       VARCHAR(200) NOT NULL,
    autor_id    INT          NOT NULL,
    gen         VARCHAR(50)  DEFAULT 'Roman',
    descriere   TEXT         DEFAULT '',
    cover_cls   VARCHAR(5)   DEFAULT 'c1',
    creat_la    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES autori(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------------
-- Tabela: mesaje
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS mesaje (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nume        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    telefon     VARCHAR(30)  DEFAULT '',
    subiect     VARCHAR(50)  NOT NULL,
    mesaj       TEXT         NOT NULL,
    citit       TINYINT(1)   DEFAULT 0,
    trimis_la   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------------
-- Tabela: admin_users
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================================
-- DATE INIȚIALE
-- =============================================================

INSERT INTO autori (nume, ani_viata, bio, bio_extra, avatar_cls) VALUES
('Mihai Eminescu', '1850 — 1889',
 'Considerat poetul național al României, Eminescu a îmbinat filozofia romantică germană cu tradiția populară românească, creând o operă lirică de o profunzime și frumusețe inegalabilă.',
 'A studiat la Viena și Berlin, absorbind filozofia lui Kant și Schopenhauer. A lucrat ca redactor la ziarul „Timpul" din București.',
 'a1'),
('Ion Creangă', '1837 — 1889',
 'Maestru al prozei populare și al povestirii umoristice, Creangă a dat literaturii române opere de neprețuit ce reflectă spiritul și înțelepciunea populară moldovenească.',
 'Prieten apropiat al lui Eminescu, pe care l-a găzduit la Iași. Scriiturile sale sunt profund ancorate în folclorul și graiul moldovenesc.',
 'a2'),
('I. L. Caragiale', '1852 — 1912',
 'Dramaturg și prozator de excepție, Caragiale a creat o comedie satirică unică ce dezvăluie cu ironie și luciditate tarele societății românești moderne.',
 'A trăit ultimii ani ai vieții la Berlin. Personajele sale — Tipătescu, Pristanda, Trahanache — au intrat în conștiința colectivă ca arhetipuri.',
 'a3'),
('George Bacovia', '1881 — 1957',
 'Poetul simbolist prin excelență al literaturii române, Bacovia a creat o lirică a singurătății și a melancoliei profunde.',
 'Născut la Bacău (de unde pseudonimul său). Culorile — plumbul, violetul, albul — sunt obsesii recurente în lirica sa.',
 'a4'),
('Marin Preda', '1922 — 1980',
 'Unul dintre cei mai importanți prozatori români din secolul XX, autorul celebrei saga „Moromeții".',
 'A trăit și scris în perioada comunistă, reușind să surprindă destinul tragic al țăranului român.',
 'a1'),
('Liviu Rebreanu', '1885 — 1944',
 'Primul mare romancier realist român, creator al romanului obiectiv în literatura română.',
 'A scris primul roman realist de amploare din literatura română, o frescă a vieții rurale transilvănene.',
 'a2'),
('George Călinescu', '1899 — 1965',
 'Critic literar și prozator de excepție, autor al monumentalei „Istorii a literaturii române".',
 'A fost și poet, dramaturg și publicist, una dintre cele mai enciclopedice minți ale culturii române.',
 'a3'),
('Camil Petrescu', '1894 — 1957',
 'Teoretician al autenticității în literatură și unul dintre cei mai importanți romancieri interbelici.',
 'A susținut că literatura trebuie să reflecte experiența directă și conștiința personajului.',
 'a4');

INSERT INTO carti (titlu, autor_id, gen, descriere, cover_cls) VALUES
('Luceafărul',            1, 'Poezie',       'Poemul filosofic capodoperă al literaturii române, o meditație despre condiția geniului.', 'c5'),
('Doina',                 1, 'Poezie',       'Poem patriotic de o forță lirică excepțională, expresie a durerii naționale.', 'c5'),
('Scrisoarea III',        1, 'Poezie',       'Satiră adresată clasei politice contemporane, cu o evocare măreață a trecutului istoric.', 'c5'),
('Amintiri din copilărie',2, 'Proză',        'Capodopera memorialistică a lui Creangă, un tablou viu al copilăriei moldovenești.', 'c2'),
('Harap Alb',             2, 'Basm',         'Cel mai celebru basm cult din literatura română, cu profunde semnificații inițiatice.', 'c2'),
('O scrisoare pierdută',  3, 'Dramaturgie',  'Comedia satirică prin excelență a literaturii române, o oglindă a societății politice.', 'c6'),
('D-ale carnavalului',    3, 'Dramaturgie',  'Farsă veselă cu personaje de o vivacitate remarcabilă, în lumea mahalalei bucureștene.', 'c6'),
('Plumb',                 4, 'Poezie',       'Poemul simbol al liricii bacoviene, expresie a apăsării existențiale și a neantului.', 'c5'),
('Lacustră',              4, 'Poezie',       'O viziune coșmarescă a existenței, cu imagini poetice de o forță tulburătoare.', 'c5'),
('Moromeții',             5, 'Roman',        'Saga familiei Moromete, un portret al țăranului român în fața schimbărilor istorice.', 'c1'),
('Ion',                   6, 'Roman',        'Drama unui țăran transilvan sfâșiat între dragostea de pământ și dragostea de femeie.', 'c2'),
('Enigma Otiliei',        7, 'Roman',        'Roman balzacian al lumii burgheze bucureștene, cu personaje memorabile.', 'c3'),
('Ultima noapte de dragoste, întâia noapte de război', 8, 'Roman', 'Autenticitate și introspecție într-un roman al lucidității și al iubirii imposibile.', 'c4');

-- Admin implicit: admin / admin123 (schimbă parola după instalare!)
-- Parolă: admin123
-- IMPORTANT: după instalare schimbă parola din admin panel sau rulează în PHP:
--   echo password_hash('parola_ta', PASSWORD_BCRYPT);
-- și actualizează hash-ul de mai jos cu UPDATE admin_users SET password='...' WHERE username='admin';
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$zMBp9HMohIOxpAvvOtwXxOD6pnk0tsYDgLPAeDo3C4uJq5b027jKu');
