CREATE DATABASE IF NOT EXISTS car_rental_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE car_rental_db;
CREATE TABLE cars (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, vehicle_type VARCHAR(40), daily_price DECIMAL(10,2) NOT NULL, seats TINYINT, fuel VARCHAR(30), transmission VARCHAR(30), description TEXT, image_url VARCHAR(500), is_available BOOLEAN DEFAULT TRUE);
CREATE TABLE customers (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(150) NOT NULL, phone VARCHAR(30) NOT NULL, email VARCHAR(160));
CREATE TABLE bookings (id INT AUTO_INCREMENT PRIMARY KEY, booking_reference VARCHAR(20) UNIQUE, customer_id INT NOT NULL, car_id INT NOT NULL, pickup_date DATE NOT NULL, return_date DATE NOT NULL, total_price DECIMAL(10,2) NOT NULL, status VARCHAR(20) DEFAULT 'Confirmed', FOREIGN KEY(customer_id) REFERENCES customers(id), FOREIGN KEY(car_id) REFERENCES cars(id));
CREATE TABLE support_messages (id INT AUTO_INCREMENT PRIMARY KEY, customer_name VARCHAR(150), email VARCHAR(160), message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO cars(name,vehicle_type,daily_price,seats,fuel,transmission,description,image_url) VALUES
('Swift','Hatchback',1800,5,'Petrol','Manual','Compact and economical for city travel',''),
('Honda City','Sedan',2500,5,'Petrol','Automatic','Comfortable sedan for longer journeys',''),
('Hyundai Creta','SUV',3000,5,'Diesel','Automatic','Spacious SUV for family outings',''),
('Kia Seltos','SUV',3500,5,'Petrol','Automatic','Stylish SUV with modern features',''),
('Toyota Innova','MPV',4200,7,'Diesel','Manual','Roomy seven-seater for groups',''),
('Mahindra Thar','SUV',5000,4,'Diesel','Manual','Adventure-ready vehicle for road trips','');
