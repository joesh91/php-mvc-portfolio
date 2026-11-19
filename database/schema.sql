
-- =====================================================
-- PHP MVC PORTFOLIO WEBSITE
-- Database schema
-- =====================================================

-- Create the portfolio database
CREATE DATABASE IF NOT EXISTS portfolio_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Select the database
USE portfolio_db;


-- =====================================================
-- TABLE 1: ADMINS
-- Stores administrator account information
-- =====================================================

CREATE TABLE IF NOT EXISTS admins (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(190) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- TABLE 2: PROJECTS
-- Stores portfolio project information
-- =====================================================

CREATE TABLE IF NOT EXISTS projects (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    title VARCHAR(150) NOT NULL,

    slug VARCHAR(180) NOT NULL UNIQUE,

    description TEXT NOT NULL,

    image VARCHAR(255) DEFAULT NULL,

    technologies VARCHAR(500) DEFAULT NULL,

    project_url VARCHAR(255) DEFAULT NULL,

    github_url VARCHAR(255) DEFAULT NULL,

    is_featured TINYINT(1) NOT NULL DEFAULT 0,

    sort_order INT NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_projects_featured (is_featured),

    INDEX idx_projects_sort_order (sort_order),

    INDEX idx_projects_created_at (created_at)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- TABLE 3: CONTACT_MESSAGES
-- Stores messages submitted through the contact form
-- =====================================================

CREATE TABLE IF NOT EXISTS contact_messages (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(190) NOT NULL,

    subject VARCHAR(150) DEFAULT NULL,

    message TEXT NOT NULL,

    is_read TINYINT(1) NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_contact_is_read (is_read),

    INDEX idx_contact_created_at (created_at)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- END OF DATABASE SCHEMA
-- =====================================================
