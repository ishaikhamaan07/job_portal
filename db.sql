-- Job Portal DB schema (MySQL)
CREATE DATABASE IF NOT EXISTS job_portal;
USE job_portal;

-- Users (applicants)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jobs
CREATE TABLE IF NOT EXISTS jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  company VARCHAR(150) NOT NULL,
  location VARCHAR(150),
  description TEXT,
  requirements TEXT,
  posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Applications
CREATE TABLE IF NOT EXISTS applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  job_id INT NOT NULL,
  user_name VARCHAR(150) NOT NULL,
  user_email VARCHAR(150) NOT NULL,
  resume_path VARCHAR(255),
  cover_letter TEXT,
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
);

-- Placement materials
CREATE TABLE IF NOT EXISTS materials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  category VARCHAR(100),
  description TEXT,
  file_path VARCHAR(255),
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO jobs (title, company, location, description, requirements) VALUES
('Junior PHP Developer', 'Acme Corp', 'Pune, India', 'Build and maintain PHP applications.', 'PHP, MySQL, HTML, CSS, JS'),
('Frontend Intern', 'DesignStudio', 'Remote', 'Assist UI team', 'HTML, CSS, JavaScript');

INSERT INTO materials (title, category, description, file_path) VALUES
('DSA Cheat Sheet', 'Interview', 'Important DSA patterns for interviews.', ''),
('Resume Tips', 'Career', 'How to craft an ATS-friendly resume.', '');