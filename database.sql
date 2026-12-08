CREATE DATABASE IF NOT EXISTS MorilloPortfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE MorilloPortfolio_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Demo login: username = admin, password = password
-- Change this password after your first login.
INSERT INTO users (username, password)
VALUES ('admin', '$2y$12$U9MM/7vnGeVNXPQTnGlkze4hRjwNS6Pn4R2kV0NTfeymOeBEJlH2S')
ON DUPLICATE KEY UPDATE username = VALUES(username);

CREATE TABLE IF NOT EXISTS personal_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  title VARCHAR(150),
  short_bio TEXT,
  about_me TEXT,
  education VARCHAR(255),
  location VARCHAR(150),
  career_interest VARCHAR(255),
  email VARCHAR(150),
  phone VARCHAR(50),
  profile_picture VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  skill_name VARCHAR(150) NOT NULL,
  category VARCHAR(150) NOT NULL DEFAULT 'General',
  proficiency INT NOT NULL DEFAULT 50
);

CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  category VARCHAR(120),
  description TEXT,
  project_link VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS experience (
  id INT AUTO_INCREMENT PRIMARY KEY,
  position VARCHAR(180) NOT NULL,
  organization VARCHAR(180),
  start_date DATE,
  end_date DATE NULL,
  description TEXT
);

INSERT INTO personal_info (full_name, title, short_bio, about_me, education, location, career_interest, email, phone)
SELECT 'Nelessa P. Morillo', 'Aspiring IT Professional',
'A Bachelor of Science in Information Technology student interested in technology, web development, and technical problem-solving.',
'I am a Bachelor of Science in Information Technology student who enjoys learning how technology works and how it can make everyday tasks easier. I am continuously developing my technical, communication, and problem-solving skills as I prepare for a career in the IT industry.',
'Bachelor of Science in Information Technology', 'Philippines',
'Web Development • IT Support • Cybersecurity • Network Administration',
'your.email@example.com', ''
WHERE NOT EXISTS (SELECT 1 FROM personal_info);

INSERT INTO skills (skill_name, category, proficiency)
SELECT 'Web Development', 'HTML, CSS, PHP, and MySQL', 70
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE skill_name='Web Development');
INSERT INTO skills (skill_name, category, proficiency)
SELECT 'Technical Support', 'Computer troubleshooting, setup, and maintenance', 70
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE skill_name='Technical Support');
INSERT INTO skills (skill_name, category, proficiency)
SELECT 'CCTV Installation & Cabling', 'Camera installation, wiring, and troubleshooting', 75
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE skill_name='CCTV Installation & Cabling');

INSERT INTO projects (title, category, description)
SELECT 'Dynamic Portfolio Website', 'WEB DEVELOPMENT', 'A responsive personal portfolio with a PHP and MySQL administration dashboard.'
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title='Dynamic Portfolio Website');
INSERT INTO projects (title, category, description)
SELECT 'CCTV Installation & Setup', 'TECHNICAL EXPERIENCE', 'Practical work involving CCTV camera installation, cable wiring, and troubleshooting.'
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title='CCTV Installation & Setup');

INSERT INTO experience (position, organization, start_date, end_date, description)
SELECT 'Bachelor of Science in Information Technology', 'College Student', '2024-08-01', NULL, 'Developing knowledge in web systems, programming, databases, and information security.'
WHERE NOT EXISTS (SELECT 1 FROM experience WHERE position='Bachelor of Science in Information Technology');
INSERT INTO experience (position, organization, start_date, end_date, description)
SELECT 'CCTV Installer and Technician', 'Hands-on Technical Experience', NULL, NULL, 'Installed and repaired CCTV camera systems; performed cable installation, wiring, and maintenance; assisted in troubleshooting CCTV and network connections.'
WHERE NOT EXISTS (SELECT 1 FROM experience WHERE position='CCTV Installer and Technician');
