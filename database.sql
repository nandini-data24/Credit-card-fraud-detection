users 
CREATE TABLE Customers ( 
    cust_id INT PRIMARY KEY, 
    name VARCHAR(50), 
    city VARCHAR(30) 
); 
CREATE TABLE CreditCards ( 
  card_no VARCHAR(16) PRIMARY KEY, 
   cust_id INT, 
  FOREIGN KEY (cust_id) REFERENCES Customers(cust_id) 
); 
CREATE TABLE Transactions ( 
    trans_id INT AUTO_INCREMENT PRIMARY KEY, 
    trans_date DATETIME, 
    card_no VARCHAR(16), 
    merchant VARCHAR(100), 
    amount DECIMAL(12,2), 
    location VARCHAR(50), 
    FOREIGN KEY (card_no) REFERENCES CreditCards(card_no) 
); -- Insert 10 customers  
INSERT INTO Customers VALUES 
(1,'Amit Sharma','Mumbai'),(2,'Priya Singh','Delhi'),(3,'Rahul Verma','Bangalore'), 
(4,'Neha Gupta','Mumbai'),(5,'Rohan Patel','Chennai'),(6,'Sneha Reddy','Hyderabad'), 
(7,'Vikram Kumar','Pune'),(8,'Ananya Joshi','Kolkata'),(9,'Arjun Mehta','Ahmedabad'), 
(10,'Ishaan Roy','Jaipur'); -- Insert their cards 
INSERT INTO CreditCards VALUES 
('4111111111111111',1),('4234567890123456',2),('5555666677778888',3),('6011122233344444',4), 
('378282246310005',5),('6011987654321098',6),('4917612345678901',7),('4532123456789012',8),
('4916998877665544',9),('373456789012345',10); -- Insert 30+ realistic transactions (safe + fraud) 
INSERT INTO Transactions (trans_date,card_no,merchant,amount,location) VALUES
('2025-11-23 03:12:00','4111111111111111','DarkWeb Market',999999.00,'Russia'), 
('2025-11-23 01:45:00','4111111111111111','Luxury Watches Dubai',890000.00,'Dubai'), 
('2025-11-22 23:59:00','378282246310005','Casino Monaco',750000.00,'Monaco'), 
('2025-11-22 22:30:00','6011987654321098','Fake Rolex Shop',450000.00,'China'), 
('2025-11-22 20:10:00','4917612345678901','Crypto Scam',1200000.00,'Nigeria'), 
('2025-11-22 14:30:00','4234567890123456','Uber',450.00,'Delhi'), 
('2025-11-22 12:15:00','4234567890123456','Swiggy',680.00,'Delhi'), 
('2025-11-22 09:20:00','4234567890123456','Reliance Fresh',3200.00,'Delhi'), 
('2025-11-21 19:45:00','5555666677778888','Myntra',8900.00,'Bangalore'), 
('2025-11-21 10:30:00','6011122233344444','Big Bazaar',15600.00,'Mumbai'), 
('2025-11-2018:00:00','4532123456789012','Amazon',12000.00,'Kolkata'  
('2025-11-1911:11:00','4916998877665544','Flipkart',18900.00,'Ahmedabad'), 
('2025-11-18 16:45:00','373456789012345','Zomato',550.00,'Jaipur');