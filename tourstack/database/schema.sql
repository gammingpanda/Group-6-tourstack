-- ============================================
-- TourStack — Home-Stay Finder
-- Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS tourstack_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tourstack_db;

-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('host','guest','admin') NOT NULL DEFAULT 'guest',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- STAYS TABLE (Home-Stay Listings)
-- ============================================
CREATE TABLE IF NOT EXISTS stays (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    host_id         INT NOT NULL,
    title           VARCHAR(200) NOT NULL,
    description     TEXT NOT NULL,
    location        VARCHAR(200) NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    max_guests      INT NOT NULL DEFAULT 1,
    cultural_tag    ENUM('Imigongo','volcanic_stone','traditional','none') DEFAULT 'none',
    photo_url       VARCHAR(300) DEFAULT NULL,
    status          ENUM('pending','verified','unverified') DEFAULT 'pending',
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- BOOKINGS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS bookings (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    stay_id         INT NOT NULL,
    guest_id        INT NOT NULL,
    check_in        DATE NOT NULL,
    check_out       DATE NOT NULL,
    nights          INT NOT NULL,
    total_price     DECIMAL(10,2) NOT NULL,
    status          ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
    message         TEXT DEFAULT NULL,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (stay_id)  REFERENCES stays(id)  ON DELETE CASCADE,
    FOREIGN KEY (guest_id) REFERENCES users(id)  ON DELETE CASCADE
);

-- ============================================
-- AUDIT LOG TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS audit_log (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT,
    user_name   VARCHAR(100),
    action      VARCHAR(255) NOT NULL,
    target      VARCHAR(100),
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================
-- SEED DATA — Default Admin + Test Users
-- ============================================

-- Password for all: "password123" (hashed with bcrypt)
INSERT INTO users (name, email, password, role) VALUES
('Admin TourStack',  'admin@tourstack.rw',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Jean Bosco',       'host@tourstack.rw',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'host'),
('Marie Claire',     'guest@tourstack.rw',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guest');

-- Sample stays
INSERT INTO stays (host_id, title, description, location, price_per_night, max_guests, cultural_tag, status) VALUES
(2, 'Volcano View Cottage', 'A beautiful stone cottage near the Virunga volcanoes. Experience local life in Musanze.', 'Musanze, Kinigi Sector', 25.00, 3, 'volcanic_stone', 'verified'),
(2, 'Imigongo Art House', 'Stay in a traditional home decorated with authentic Imigongo geometric art.', 'Musanze, Muhoza', 18.00, 2, 'Imigongo', 'verified'),
(2, 'Traditional Rwandan Home', 'Immerse yourself in Rwandan culture with a local family in Musanze.', 'Musanze, Cyuve Sector', 15.00, 4, 'traditional', 'pending');

-- Sample bookings
INSERT INTO bookings (stay_id, guest_id, check_in, check_out, nights, total_price, status) VALUES
(1, 3, '2026-03-10', '2026-03-13', 3, 75.00, 'Confirmed'),
(2, 3, '2026-03-20', '2026-03-22', 2, 36.00, 'Pending');
