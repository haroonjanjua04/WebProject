CREATE DATABASE IF NOT EXISTS fellowship_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fellowship_portal;

DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS programs;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(100) NOT NULL,
    duration_weeks INT NOT NULL,
    description TEXT NOT NULL,
    deadline DATE NOT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    program_id INT NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    city VARCHAR(100),
    university VARCHAR(160) NOT NULL,
    motivation TEXT NOT NULL,
    document VARCHAR(255),
    status ENUM('Pending', 'Shortlisted', 'Accepted', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_applications_programs
        FOREIGN KEY (program_id) REFERENCES programs(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('New', 'Read') NOT NULL DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (name, email, password, role) VALUES
('System Admin', 'admin@example.com', '$2y$12$XbswFbKU.sVJjB2fBPgfjuvEuRQDExRqhYOfFC9Bdj0rp5xKk3Zl.', 'Admin');

INSERT INTO programs (title, category, duration_weeks, description, deadline, status) VALUES
('Digital Education Fellowship', 'Digital Learning', 6, 'A student fellowship focused on digital education, online learning tools, and community awareness campaigns.', '2026-08-15', 'Active'),
('Youth Leadership Fellowship', 'Leadership', 8, 'A leadership development program for students interested in civic engagement, communication, and project execution.', '2026-08-30', 'Active'),
('Cyber Awareness Fellowship', 'Cybersecurity', 4, 'A practical awareness program focused on safe internet use, password security, phishing prevention, and digital responsibility.', '2026-09-10', 'Active'),
('Community Innovation Fellowship', 'Social Impact', 5, 'A community focused program where students design small projects for education, awareness, and local development.', '2026-09-20', 'Inactive');

INSERT INTO applications (program_id, full_name, email, phone, city, university, motivation, document, status) VALUES
(1, 'Ayesha Khan', 'ayesha@example.com', '+92 300 1111111', 'Rawalpindi', 'Fatima Jinnah Women University', 'I want to participate because digital education can improve access to learning for students in underserved communities.', NULL, 'Pending'),
(2, 'Bilal Ahmed', 'bilal@example.com', '+92 300 2222222', 'Islamabad', 'COMSATS University', 'I am interested in youth leadership and want to improve my project management and public speaking skills.', NULL, 'Shortlisted');

INSERT INTO contact_messages (name, email, subject, message, status) VALUES
('Sara Ali', 'sara@example.com', 'Program eligibility', 'Please share details about eligibility criteria for the digital education fellowship.', 'New'),
('Usman Raza', 'usman@example.com', 'Application deadline', 'I want to confirm the application deadline for the youth leadership fellowship.', 'Read');
