-- Seed trains table and sample train rows
CREATE TABLE IF NOT EXISTS `trains` (
  `train_id` INT AUTO_INCREMENT PRIMARY KEY,
  `train_number` VARCHAR(50) NOT NULL UNIQUE,
  `train_name` VARCHAR(255) NOT NULL,
  `start_point` VARCHAR(100) NOT NULL,
  `end_point` VARCHAR(100) NOT NULL,
  `departure_time` VARCHAR(30) DEFAULT NULL,
  `arrival_time` VARCHAR(30) DEFAULT NULL,
  `price` DECIMAL(10,2) DEFAULT 0.00,
  `total_seats` INT DEFAULT 72,
  `available_seats` INT DEFAULT 72,
  `status` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Sample trains
INSERT IGNORE INTO trains (train_number, train_name, start_point, end_point, departure_time, arrival_time, price, total_seats, available_seats)
VALUES
('12301','Rajdhani Express','New Delhi','Mumbai','07:00','15:30',1500.00, 72, 72),
('12015','Shatabdi Express','New Delhi','Agra','06:45','08:25',650.00, 72, 72),
('11019','Duronto Express','Mumbai','Chennai','21:40','10:30',1200.00, 72, 72),
('12509','Garib Rath','Bangalore','Hyderabad','09:10','16:20',450.00, 72, 72),
('15659','Passenger Local','Kolkata','Howrah','05:30','06:05',50.00, 120, 120),
('20801','Intercity Express','Pune','Goa','08:00','13:20',800.00, 72, 72),
('19305','Mail Express','Ahmedabad','Surat','07:20','10:10',300.00, 72, 72),
('15717','Rajkot Express','Rajkot','Mumbai','20:00','06:15',700.00, 72, 72),
('16124','Coastal Express','Chennai','Vishakhapatnam','10:30','21:00',950.00, 72, 72),
('22401','Superfast Express','Hyderabad','Delhi','22:00','10:00',1600.00, 72, 72);

-- Additional sample trains to make 20 entries
INSERT IGNORE INTO trains (train_number, train_name, start_point, end_point, departure_time, arrival_time, price, total_seats, available_seats)
VALUES
('17021','Midland Express','Nagpur','Pune','05:00','12:30',780.00,72,72),
('17645','Sahyadri Runner','Pune','Kolhapur','06:50','10:45',420.00,72,72),
('22911','Hills Link','Nashik','Pune','14:20','17:50',380.00,72,72),
('20845','Seaside Express','Surat','Goa','09:15','20:40',1150.00,96,96),
('12575','Desert Arrow','Jaipur','Bhopal','07:30','13:50',640.00,72,72),
('12167','Capital Connector','Lucknow','Delhi','06:10','12:15',820.00,120,120),
('14109','South Link','Bangalore','Hyderabad','16:00','23:45',870.00,72,72),
('15033','TriCity Express','Ahmedabad','Vadodara','08:20','09:50',250.00,72,72),
('13127','River Runner','Vadodara','Surat','11:30','13:10',200.00,72,72),
('18321','Golden Route','Hyderabad','Vijayawada','05:45','09:40',430.00,72,72);
