CREATE DATABASE IF NOT EXISTS nirvaran_setu
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nirvaran_setu;

CREATE TABLE IF NOT EXISTS complaints (
    complaint_id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_id VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    location VARCHAR(150) NOT NULL,
    status ENUM('Submitted','In Review','In Progress','Resolved','Rejected') NOT NULL DEFAULT 'Submitted',
    remarks TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS officers (
    officer_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL
);

-- Demo officer: username = officer, password = ChangeMe123!
-- Change this password after first login / before any real deployment.
INSERT IGNORE INTO officers (username, password, department)
VALUES ('officer', '$2y$12$2lwr0nFYS/om0fKm8RBTC.hXPfZlNCO9Gi.xj6H/4PYkwDu1wi61m', 'General Administration');
