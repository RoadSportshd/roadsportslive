-- RoadSports Database Structure
CREATE DATABASE IF NOT EXISTS roadsports CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE roadsports;

-- Kanallar tablosu
CREATE TABLE IF NOT EXISTS channels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    stream_url TEXT NOT NULL,
    image_url TEXT,
    team1_name VARCHAR(100),
    team1_logo TEXT,
    team2_name VARCHAR(100),
    team2_logo TEXT,
    match_time VARCHAR(50),
    match_date DATE,
    status ENUM('live', 'scheduled', 'ended') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin ayarları tablosu
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Varsayılan admin şifresi
INSERT INTO settings (setting_key, setting_value) VALUES 
('admin_password', 'taha7171'),
('site_title', 'RoadSports'),
('site_description', 'En İyi Futbol Canlı Yayınları');

-- Örnek kanal verileri
INSERT INTO channels (name, stream_url, image_url, team1_name, team1_logo, team2_name, team2_logo, match_time, match_date, status) VALUES
('Süper Lig Maçı', 'https://example.com/stream1.m3u8', 'https://images.pexels.com/photos/274422/pexels-photo-274422.jpeg', 'Galatasaray', 'https://upload.wikimedia.org/wikipedia/tr/thumb/6/63/Galatasaray_Sports_Club_Logo.svg/1200px-Galatasaray_Sports_Club_Logo.svg.png', 'Fenerbahçe', 'https://upload.wikimedia.org/wikipedia/tr/thumb/b/be/Fenerbah%C3%A7e_SK.png/1200px-Fenerbah%C3%A7e_SK.png', '20:00', CURDATE(), 'live'),
('La Liga', 'https://example.com/stream2.m3u8', 'https://images.pexels.com/photos/46798/the-ball-stadion-football-the-pitch-46798.jpeg', 'Real Madrid', 'https://upload.wikimedia.org/wikipedia/tr/thumb/c/c7/Logo_Real_Madrid.svg/1200px-Logo_Real_Madrid.svg.png', 'Barcelona', 'https://upload.wikimedia.org/wikipedia/tr/thumb/f/f1/FC_Barcelona.svg/1200px-FC_Barcelona.svg.png', '22:00', CURDATE(), 'scheduled');