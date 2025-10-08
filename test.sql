CREATE TABLE Persons (
	PersonID INT PRIMARY KEY AUTO_INCREMENT,
	Name VARCHAR (60),
	Age INT,
	Address VARCHAR (100)
);

INSERT INTO Persons (Person_Name, Person_Age, Person_Address) VALUES
('Alice Johnson', 30, '123 Maple Street'),
('Bob Smith', 45, '456 Oak Avenue'),
('Carol Davis', 28, '789 Pine Road'),
('David Wilson', 35, '101 Birch Boulevard'),
('Eva Brown', 22, '202 Cedar Lane');