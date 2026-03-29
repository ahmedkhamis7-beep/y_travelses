-- ≈‰‘«¡ ﬁ«⁄œ… «·»Ì«‰« 
CREATE DATABASE IF NOT EXISTS reservation;
USE reservation;

-- ÃœÊ· «·„” Œœ„Ì‰ («·„ÿ·Ê»)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('admin', 'user') DEFAULT 'user',
    profile_image VARCHAR(255),
    birth_date DATE,
    remember_token VARCHAR(100),
    token_expiry DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ÃœÊ· «·ÕÃÊ“«  («·„ÊÃÊœ „”»ﬁ« „⁄ ≈÷«›… «·⁄·«ﬁ…)
CREATE TABLE customer (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    DATE DATE NOT NULL,
    user_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ≈œŒ«· „œÌ— «› —«÷Ì (ﬂ·„… «·„—Ê—: Admin@123)
INSERT INTO users (name, email, password, user_type) VALUES 
('„œÌ— «·‰Ÿ«„', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ≈œŒ«· „” Œœ„  Ã—Ì»Ì (ﬂ·„… «·„—Ê—: User@123)
INSERT INTO users (name, email, password, user_type, birth_date) VALUES 
('„” Œœ„  Ã—Ì»Ì', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '1990-01-01');

-- ≈œŒ«· »Ì«‰«   Ã—Ì»Ì… ··ÕÃÊ“« 
INSERT INTO customer (name, email, phone, DATE, user_id) VALUES
('√Õ„œ „Õ„œ', 'ahmed@example.com', '0501234567', '2024-01-15', 2),
('”«—… ⁄·Ì', 'sara@example.com', '0517654321', '2024-01-20', 2),
('„Õ„œ Œ«·œ', 'mohammed@example.com', '0551112233', '2024-01-25', NULL);