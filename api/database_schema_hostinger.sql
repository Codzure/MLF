-- Mwea LFC Foundation Database Schema
-- For Hostinger with prefix: u365861277_
-- IMPORTANT: Remove the CREATE DATABASE line - Hostinger creates the database for you

-- Use the database (Hostinger will already have this selected)
-- USE u365861277_mwea_lfc_db; -- Comment this out, not needed in phpMyAdmin

-- Teams table
CREATE TABLE teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('senior', 'youth', 'academy') DEFAULT 'senior',
    founded_year YEAR,
    description TEXT,
    logo_url VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Players table
CREATE TABLE players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(50),
    jersey_number INT,
    age INT,
    height VARCHAR(10),
    weight VARCHAR(10),
    bio TEXT,
    photo_url VARCHAR(255),
    status ENUM('active', 'injured', 'suspended', 'retired') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL
);

-- Leadership table
CREATE TABLE leadership (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    category ENUM('club_leadership', 'executive_committee', 'community_leadership') NOT NULL,
    bio TEXT,
    photo_url VARCHAR(255),
    email VARCHAR(100),
    phone VARCHAR(20),
    initials VARCHAR(5),
    order_priority INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Matches table
CREATE TABLE matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    home_team VARCHAR(100) NOT NULL,
    away_team VARCHAR(100) NOT NULL,
    home_team_logo VARCHAR(255),
    away_team_logo VARCHAR(255),
    match_date DATETIME NOT NULL,
    venue VARCHAR(150),
    league VARCHAR(100),
    matchday INT,
    status ENUM('scheduled', 'live', 'finished', 'postponed', 'cancelled') DEFAULT 'scheduled',
    home_score INT DEFAULT NULL,
    away_score INT DEFAULT NULL,
    attendance INT DEFAULT NULL,
    match_description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- News table
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    category ENUM('match_report', 'transfer', 'general', 'community', 'announcement') DEFAULT 'general',
    author VARCHAR(100),
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    published_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Gallery table
CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    image_url VARCHAR(255) NOT NULL,
    category ENUM('match', 'training', 'community', 'events', 'facilities') DEFAULT 'match',
    event_date DATE,
    photographer VARCHAR(100),
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'archived') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sponsors table
CREATE TABLE sponsors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    logo_url VARCHAR(255),
    website_url VARCHAR(255),
    category ENUM('title', 'official', 'community', 'media') DEFAULT 'community',
    description TEXT,
    contact_person VARCHAR(100),
    contact_email VARCHAR(100),
    contact_phone VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    order_priority INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- League table standings
CREATE TABLE league_standings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(100) NOT NULL,
    logo_url VARCHAR(255),
    position INT NOT NULL,
    played INT DEFAULT 0,
    won INT DEFAULT 0,
    drawn INT DEFAULT 0,
    lost INT DEFAULT 0,
    goals_for INT DEFAULT 0,
    goals_against INT DEFAULT 0,
    goal_difference INT DEFAULT 0,
    points INT DEFAULT 0,
    form VARCHAR(10), -- Last 5 matches: WWDLL
    season VARCHAR(20) DEFAULT '2024/25',
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Settings table for dynamic content
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    category VARCHAR(50) DEFAULT 'general',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data

-- Teams
INSERT INTO teams (name, category, founded_year, description) VALUES 
('Mwea Legends FC', 'senior', 2024, 'Premier team representing Mwea community in competitive football'),
('Mwea Youth FC', 'youth', 2024, 'Development team for young talents'),
('Mwea Academy', 'academy', 2024, 'Training academy for future stars');

-- Leadership data
INSERT INTO leadership (name, position, category, initials, order_priority) VALUES 
('Gudson Muchina', 'Club Patron', 'club_leadership', 'GM', 1),
('Ndiga Njeru', 'Club Chairman', 'club_leadership', 'NN', 2),
('Joseph Kenyatta', 'Club Secretary', 'club_leadership', 'JK', 3),
('Elias Mugane', 'Head Coach', 'club_leadership', 'EM', 4),
('Kennedy Mulei', 'Vice Chairman', 'executive_committee', 'KM', 1),
('Patrick Mwangi', 'Treasurer', 'executive_committee', 'PM', 2),
('Julius Mutugi', 'Assistant Secretary', 'executive_committee', 'JM', 3),
('Michael Kago', 'Organizing Secretary', 'executive_committee', 'MK', 4),
('Braswell Wambua', 'Sports Coordinator', 'community_leadership', 'BW', 1),
('Antony Macharia', 'Community Outreach', 'community_leadership', 'AM', 2),
('James Karuru', 'Youth Development', 'community_leadership', 'JK', 3),
('Peter Muriuki', 'Equipment Manager', 'community_leadership', 'PM', 4);

-- Sample sponsors
INSERT INTO sponsors (name, category, description, order_priority) VALUES 
('Equity Bank', 'official', 'Official banking partner providing financial services', 1),
('Nice City', 'community', 'Local community sponsor supporting youth development', 2),
('KCB Bank', 'official', 'Banking partner for team operations', 3),
('EastMatt Supermarket', 'community', 'Local retail partner supporting the community', 4),
('Thibiti Water Drops', 'community', 'Local water supplier and community partner', 5);

-- Sample match
INSERT INTO matches (home_team, away_team, match_date, venue, league, matchday, match_description) VALUES 
('Mwea Legends FC', 'Kisumu Lakeside FC', '2025-08-17 15:00:00', 'Gathigiriri Prisons Grounds, Kirinyaga', 'Premier League', 28, 'Join us for our upcoming battle as we continue our journey in the Premier League.');

-- Sample settings
INSERT INTO settings (setting_key, setting_value, description, category) VALUES 
('club_name', 'Mwea Legends FC', 'Official club name', 'general'),
('club_founded', '2024', 'Year the club was founded', 'general'),
('training_ground', 'Gathigiriri Prisons Grounds, Kirinyaga', 'Main training facility', 'contact'),
('contact_phone', '+254 712 345 678', 'Primary contact phone', 'contact'),
('contact_email', 'info@mwealegends.com', 'Primary contact email', 'contact'),
('training_times', 'Tuesday & Thursday: 5:00 PM - 7:00 PM<br>Saturday: 3:00 PM - 6:00 PM', 'Training schedule', 'contact');

-- Create indexes for better performance
CREATE INDEX idx_matches_date ON matches(match_date);
CREATE INDEX idx_news_published ON news(published_at, status);
CREATE INDEX idx_gallery_category ON gallery(category, event_date);
CREATE INDEX idx_leadership_category ON leadership(category, order_priority);
CREATE INDEX idx_sponsors_category ON sponsors(category, order_priority);
