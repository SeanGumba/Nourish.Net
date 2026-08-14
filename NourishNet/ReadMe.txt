**1**
CREATE DATABASE nourish;

names table -CREATE TABLE names (fullname VARCHAR(50) NOT NULL PRIMARY KEY);

dhistory table - CREATE TABLE dhistory (history_id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(50), email VARCHAR(50), donorloc VARCHAR(50), placetodonate VARCHAR(50), pickupdate DATE, pickuptime VARCHAR(20), foodtype VARCHAR(30), quantity VARCHAR(15), expiration DATE, FOREIGN KEY (fullname) REFERENCES names(fullname)
);

donquan table - CREATE TABLE donquan (foodtypeid INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, CannedGoods INT(11), Rice INT(11), InstantNoodles INT(11), BiscuitsandCrackers INT(11), PowderedMilkorCoffee INT(11), InstantOatmealorPorridge INT(11));


pending table - CREATE TABLE pending (pending_id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, Organization VARCHAR(50) NOT NULL, Typeoffooddonated VARCHAR(50) NOT NULL, FoodQuantity VARCHAR(50) NOT NULL, Status VARCHAR(50) NOT NULL);


adminaccount table - CREATE TABLE adminaccount (admin_id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL, password VARCHAR(50) NOT NULL);



**2**

INSERT INTO adminaccount (username, password) VALUES ('admin123', 'password123');


**3**

INSERT INTO donquan (CannedGoods, Rice, Instant Noodles, BiscuitsandCrackers, PowderedMilkorCoffee, InstantOatmealorPorridge) VALUES (0,0,0,0,0,0);
