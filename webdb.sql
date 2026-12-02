CREATE DATABASE IF NOT EXISTS groupC;
USE groupC;

CREATE TABLE IF NOT EXISTS fishproducts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    priceunit VARCHAR(100) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    type VARCHAR(100) NOT NULL,
    imagename VARCHAR(100)
);


INSERT INTO fishproducts (name, price, priceunit, stock, type, imagename) VALUES
('Cod', 12.99, 'per pound', 32, 'dead', 'images/cod.jpg'),	
('Smallmouth Bass', 9.99, 'per pound', 30, 'dead', 'images/smallmouth.jpg'),
('Largemouth Bass', 11.99, 'per pound', 27, 'dead', 'images/largemouth.jpg'),
('Hugemouth Bass', 14.99, 'per pound', 13, 'dead', 'images/hugemouth.png'),
('Goldfish', 3.99, 'each', 36, 'alive', 'images/goldfish.jpg'),
('Koi', 34.99, 'each', 23, 'alive', 'images/koifish.jpg'),
('Pixel Fish', 14.99, 'each', 18, 'alive', 'images/mcfish.webp'),
('Great White Shark', 24.99, 'per pound', 2, 'dead', 'images/greatwhite.jpg'),
('Hammerhead Shark', 19.99, 'per pound', 3, 'dead', 'images/hammerhead.jpg'),
('Goblin Shark', 34.99, 'per pound', 2, 'dead', 'images/goblinshark.jpg'),
('Loan Shark', 55.99, 'per pound', 1, 'alive', 'images/loanshark.png'),
('Pool Shark', 49.99, 'per pound', 1, 'alive', 'images/poolshark.png'),
('Catfish', 8.99, 'per pound', 25, 'dead', 'images/catfish.jpg'),
('Fishcat', 11.99, 'per pound', 14, 'alive', 'images/fishcat.png'),
('Lionfish', 24.99, 'each', 20, 'dead', 'images/lionfish.jpg'),
('Clownfish', 19.99, 'each', 28, 'alive', 'images/clownfish'),
('Blue Tang', 21.99, 'each', 24, 'alive', 'images/bluetang.jpg'),
('Moray Eel', 89.99, 'each', 9, 'alive', 'images/moray.jpg'),
('Pufferfish', 49.99, 'each', 11, 'dead', 'images/puffer.jpg'),
('Magikarp', 500.00, 'each', 5, 'alive', 'images/magikarp.jpg'),
('Fishpicable Me', 31.99, 'each', 6, 'alive', 'images/minion.png'),
('Blobfish', 99.99, 'each', 12, 'alive', 'images/blobfish.jpg'),
('Spiny Lumpsucker', 39.99, 'each', 14, 'alive', 'images/spiny.jpg'),
('Rainbow Trout', 11.99, 'per pound', 28, 'dead', 'images/rainbow.jpg'),
('Salmon', 15.99, 'per pound', 33, 'dead', 'images/salmon.jpg'),
('Crab', 16.99, 'per pound', 24, 'alive', 'images/crab.jpg'),
('Shrimp', 12.99, 'per pound', 81, 'dead', 'images/shrimp.jpg'),
('Lobster', 24.99, 'per pound', 19, 'alive', 'images/lobster.jpg'),
('King Crab', 44.99, 'per pound', 8, 'alive', 'images/kingcrab.jpg'),
('Holy Crab', 77.77, 'per pound', 1, 'alive', 'images/holycrab.png'),
('Clam', 6.99, 'per pound', 58, 'alive', 'images/clam.jpg'),
('Scallop', 14.99, 'per pound', 50, 'alive', 'images/scallop.jpg'),
('Tuna', 18.99, 'per pound', 13, 'dead', 'images/tuna.jpg'),
('Bluefin Tuna', 59.99, 'per pound', 2, 'dead', 'images/bluefin.jpg'),
('Sea Urchin', 24.99, 'per pound', 5, 'dead', 'images/urchin.jpg'),
('Swordfish', 19.99, 'per pound', 4, 'dead', 'images/swordfish.jpg'),
('Fishsword', 199.99, 'each', 3, 'dead', 'images/fishsword.png'),
('Squid', 8.99, 'per pound', 25, 'dead', 'images/squid.jpg'),
('Giant Squid', 29.99, 'per pound', 1, 'dead', 'images/giantsquid.jpg'),
('Octopus', 18.99, 'per pound', 15, 'dead', 'images/octo.jpg'),
('Sea Cucumber', 12.99, 'per pound', 19, 'dead', 'images/seacuke.jpg'),
('Regular Cucumber', 0.99, 'per pound', 20, '"dead"', 'images/cuke.jpg'),
('Joe Bidenfish', 39.99, 'per pound', 1, 'alive', 'images/biden.png'),
('Seahorse', 39.99, 'each', 31, 'alive', 'images/seahorse.jpg'),
('Cosmic Fish', 18.99, 'per pound', 2, 'dead', 'images/cosmic.png'),
('Fish Filet', 10.99, 'per pound', 48, 'filet', 'images/filet.jpg'),
('Salmon Filet', 18.99, 'per pound', 45, 'filet', 'images/salmonfilet.jpg'),
('Order of Calamari', 14.99, 'each', 20, 'filet', 'images/calamari.jpg'),
('Filet o Fish', 5.99, 'each', 30, 'filet', 'images/mcd.jpg'),
('Goldfish Crackers', 2.99, 'each', 41, 'filet', 'images/goldfishcracker.jpg')
ON DUPLICATE KEY UPDATE name=VALUES(name), price=VALUES(price), stock=VALUES(stock);

CREATE TABLE Users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    IsAdmin BOOLEAN NOT NULL DEFAULT FALSE
);

INSERT INTO Users (Username, Password, IsAdmin)
VALUES
('admin', 'adminpass', TRUE);

ALTER TABLE Users
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'customer';

USE groupC;

SELECT username, role FROM users;

UPDATE users
SET role = 'employee'
WHERE username = 'iw062';

SELECT username, role FROM users
WHERE username = 'iw062';

ALTER TABLE fishproducts
ADD COLUMN weight INT NOT NULL DEFAULT 1
AFTER priceunit;

DESCRIBE fishproducts;
SELECT * FROM fishproducts;

USE groupC;

UPDATE users
SET role = 'admin'
WHERE username = 'iw062';

SELECT username, role
FROM users
WHERE username = 'iw062';
