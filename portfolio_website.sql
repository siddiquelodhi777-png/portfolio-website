-- ==========================================
-- Portfolio Website Database
-- ==========================================

CREATE DATABASE IF NOT EXISTS portfolio_website;

USE portfolio_website;

-- ==========================================
-- Contact Table
-- ==========================================

CREATE TABLE contacts (

    id INT AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(100) NOT NULL,

    email VARCHAR(100) NOT NULL,

    subject VARCHAR(150) NOT NULL,

    message TEXT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- ==========================================
-- Sample Data
-- ==========================================

INSERT INTO contacts(full_name,email,subject,message)
VALUES
(
'John Doe',
'john@gmail.com',
'Portfolio',
'Excellent Website!'
);