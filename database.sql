-- Menstrual Cycle Tracker Database Schema

-- USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone_number VARCHAR(20) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    sms_enabled BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- CYCLE LOGS
CREATE TABLE cycle_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    log_date DATE NOT NULL,
    period BOOLEAN DEFAULT FALSE,
    flow ENUM('Light', 'Medium', 'Heavy') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    UNIQUE KEY unique_log (user_id, log_date)
);

-- SYMPTOMS
CREATE TABLE symptoms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO symptoms (name) VALUES
('Cramps'), ('Bloating'), ('Headache'), ('Acne'), ('Fatigue'),
('Breast Tenderness'), ('Back Pain'), ('Nausea'), ('Mood Swings'), ('Food Cravings');

-- CYCLE LOG SYMPTOMS
CREATE TABLE cycle_log_symptoms (
    log_id INT NOT NULL,
    symptom_id INT NOT NULL,
    PRIMARY KEY (log_id, symptom_id),
    FOREIGN KEY (log_id) REFERENCES cycle_logs(id) ON DELETE CASCADE,
    FOREIGN KEY (symptom_id) REFERENCES symptoms(id) ON DELETE CASCADE
);

-- REMINDERS
CREATE TABLE reminders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    reminder_date DATE NOT NULL,
    message VARCHAR(255) NOT NULL,
    sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- User settings for cycle and period length
CREATE TABLE IF NOT EXISTS user_settings (
    user_id INT PRIMARY KEY,
    cycle_length INT DEFAULT 28,
    period_length INT DEFAULT 5,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ADMIN TABLE
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
); 