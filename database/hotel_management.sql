-- Acacia Grand Hotel Management System
-- Import this file into MySQL 8.0+ (phpMyAdmin or MySQL CLI).
-- All customer names, email addresses, phone values and reservations below are fictional demo data.

CREATE DATABASE IF NOT EXISTS hotel_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_management;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS room_types;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(25) NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

CREATE TABLE room_types (
    id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    description VARCHAR(500) NOT NULL,
    default_capacity TINYINT UNSIGNED NOT NULL DEFAULT 2,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE rooms (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(12) NOT NULL UNIQUE,
    room_type_id SMALLINT UNSIGNED NOT NULL,
    floor TINYINT UNSIGNED NOT NULL DEFAULT 1,
    capacity TINYINT UNSIGNED NOT NULL DEFAULT 2,
    price_per_night DECIMAL(10,2) NOT NULL,
    description VARCHAR(500) NOT NULL,
    status ENUM('available','maintenance') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_rooms_type FOREIGN KEY (room_type_id) REFERENCES room_types(id),
    CONSTRAINT chk_room_capacity CHECK (capacity BETWEEN 1 AND 10),
    CONSTRAINT chk_room_price CHECK (price_per_night > 0),
    INDEX idx_rooms_status_capacity (status, capacity),
    INDEX idx_rooms_type (room_type_id)
) ENGINE=InnoDB;

CREATE TABLE bookings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_reference VARCHAR(20) NOT NULL UNIQUE,
    user_id BIGINT UNSIGNED NOT NULL,
    room_id BIGINT UNSIGNED NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests TINYINT UNSIGNED NOT NULL,
    nights SMALLINT UNSIGNED NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    status ENUM('pending','confirmed','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'pending',
    payment_status ENUM('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
    special_requests VARCHAR(500) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE RESTRICT,
    CONSTRAINT chk_booking_dates CHECK (check_out > check_in),
    CONSTRAINT chk_booking_guests CHECK (guests >= 1),
    CONSTRAINT chk_booking_nights CHECK (nights >= 1),
    INDEX idx_bookings_room_dates (room_id, check_in, check_out, status),
    INDEX idx_bookings_user_created (user_id, created_at),
    INDEX idx_bookings_status (status),
    INDEX idx_bookings_payment_status (payment_status)
) ENGINE=InnoDB;

-- Demo administrator and customer accounts.
-- Demo admin password: Admin@12345
-- Demo customer password (all sample customers): Customer@123
INSERT INTO users (id, full_name, email, phone, password_hash, role) VALUES
(1, 'Hotel Administrator', 'admin@acaciagrand.example', 'DEMO-NOT-A-REAL-PHONE', '$2y$12$dYZDfQApaFDODM2VSnn43O6me6mrjGDRt.52f68DZNIS5S2HBh0YO', 'admin'),
(2, 'Amina Wanjiku', 'amina.wanjiku@example.test', 'DEMO-0001', '$2y$12$xSL4m9gcmJUxFZtSbcdU4eKf.9.w6XS56M1cFo37FY.dC78XiuV3e', 'customer'),
(3, 'Brian Otieno', 'brian.otieno@example.test', 'DEMO-0002', '$2y$12$xSL4m9gcmJUxFZtSbcdU4eKf.9.w6XS56M1cFo37FY.dC78XiuV3e', 'customer'),
(4, 'Njeri Kamau', 'njeri.kamau@example.test', 'DEMO-0003', '$2y$12$xSL4m9gcmJUxFZtSbcdU4eKf.9.w6XS56M1cFo37FY.dC78XiuV3e', 'customer'),
(5, 'David Mwangi', 'david.mwangi@example.test', 'DEMO-0004', '$2y$12$xSL4m9gcmJUxFZtSbcdU4eKf.9.w6XS56M1cFo37FY.dC78XiuV3e', 'customer'),
(6, 'Faith Achieng', 'faith.achieng@example.test', 'DEMO-0005', '$2y$12$xSL4m9gcmJUxFZtSbcdU4eKf.9.w6XS56M1cFo37FY.dC78XiuV3e', 'customer');

INSERT INTO room_types (id, name, description, default_capacity) VALUES
(1, 'Classic Single', 'A practical, peaceful room designed for solo travellers, with a comfortable bed and a quiet work area.', 1),
(2, 'Deluxe Double', 'A generous room with a queen bed, a relaxed seating corner and thoughtful details for a comfortable stay.', 2),
(3, 'Family Suite', 'A larger suite with flexible sleeping space and room for the whole family to settle in.', 4);

INSERT INTO rooms (id, room_number, room_type_id, floor, capacity, price_per_night, description, status) VALUES
(1, '101', 1, 1, 1, 6500.00, 'Bright, calm and thoughtfully arranged, with a comfortable single bed and a dedicated workspace.', 'available'),
(2, '102', 1, 1, 1, 6800.00, 'A peaceful single room with warm finishes, practical storage and a garden-facing outlook.', 'available'),
(3, '201', 2, 2, 2, 9500.00, 'A welcoming double room with a queen bed, soft lighting and a small seating area.', 'available'),
(4, '202', 2, 2, 2, 9900.00, 'A spacious deluxe room with a queen bed, a work desk and a relaxing lounge chair.', 'available'),
(5, '203', 2, 2, 2, 10200.00, 'A refined double room with generous natural light and a quiet view across the neighbourhood.', 'available'),
(6, '301', 3, 3, 4, 14500.00, 'A family-friendly suite with flexible sleeping arrangements and a separate sitting space.', 'available'),
(7, '302', 3, 3, 4, 15200.00, 'A roomy suite for families or small groups, with extra storage and a comfortable lounge area.', 'available'),
(8, '103', 1, 1, 1, 6300.00, 'A simple, comfortable single room with everything needed for a restful overnight stay.', 'maintenance'),
(9, '204', 2, 2, 2, 9700.00, 'A comfortable deluxe room with a queen bed and convenient in-room work space.', 'available'),
(10, '303', 3, 3, 4, 14900.00, 'A bright family suite offering extra room to relax after a busy day in the city.', 'available');

-- Sample upcoming reservations for portfolio demonstration.
INSERT INTO bookings (id, booking_reference, user_id, room_id, check_in, check_out, guests, nights, price_per_night, total_amount, status, payment_status, special_requests, created_at) VALUES
(1, 'AC2701-A1B2C3', 2, 1, '2027-01-15', '2027-01-18', 1, 3, 6500.00, 19500.00, 'confirmed', 'paid', 'Late arrival requested.', '2026-12-20 10:15:00'),
(2, 'AC2701-D4E5F6', 3, 3, '2027-01-20', '2027-01-23', 2, 3, 9500.00, 28500.00, 'pending', 'unpaid', 'A quiet room preferred.', '2026-12-22 14:40:00'),
(3, 'AC2702-G7H8J9', 4, 6, '2027-02-05', '2027-02-09', 4, 4, 14500.00, 58000.00, 'confirmed', 'unpaid', 'Travelling with children.', '2026-12-24 09:05:00'),
(4, 'AC2702-K1L2M3', 5, 5, '2027-02-12', '2027-02-14', 2, 2, 10200.00, 20400.00, 'cancelled', 'refunded', NULL, '2026-12-26 16:20:00'),
(5, 'AC2703-N4P5Q6', 6, 7, '2027-03-08', '2027-03-11', 3, 3, 15200.00, 45600.00, 'pending', 'unpaid', 'Extra pillows requested.', '2026-12-28 11:30:00');
