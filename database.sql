-- ============================================================
--  HopeHarbor NGO Website - Database Schema
--  Run this in phpMyAdmin or MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS hopeharbor_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE hopeharbor_db;

-- -------------------------------------------------------
-- Table: donations
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS donations (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  donor_name    VARCHAR(120)  NOT NULL,
  donor_email   VARCHAR(180)  NOT NULL,
  amount        DECIMAL(10,2) NOT NULL,
  cause         VARCHAR(100)  NOT NULL DEFAULT 'General Fund',
  message       TEXT,
  payment_ref   VARCHAR(80)   UNIQUE,
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table: volunteers
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS volunteers (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(120)  NOT NULL,
  email         VARCHAR(180)  NOT NULL UNIQUE,
  phone         VARCHAR(20),
  skills        VARCHAR(255),
  availability  ENUM('weekdays','weekends','both','flexible') DEFAULT 'flexible',
  message       TEXT,
  status        ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table: contacts
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS contacts (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(120)  NOT NULL,
  email         VARCHAR(180)  NOT NULL,
  subject       VARCHAR(200),
  message       TEXT          NOT NULL,
  is_read       TINYINT(1)    DEFAULT 0,
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table: causes
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS causes (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title         VARCHAR(150)  NOT NULL,
  description   TEXT,
  goal_amount   DECIMAL(10,2) NOT NULL DEFAULT 0,
  raised_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  image_url     VARCHAR(255),
  is_active     TINYINT(1)    DEFAULT 1,
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table: testimonials
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS testimonials (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  author_name   VARCHAR(120)  NOT NULL,
  author_role   VARCHAR(100),
  content       TEXT          NOT NULL,
  avatar_initials VARCHAR(4),
  rating        TINYINT       DEFAULT 5,
  is_active     TINYINT(1)    DEFAULT 1,
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Seed: Causes
-- -------------------------------------------------------
INSERT INTO causes (title, description, goal_amount, raised_amount, image_url) VALUES
('Clean Water Initiative',
 'Providing safe drinking water to 50,000 families in drought-hit regions by building wells, rainwater harvesting systems, and water purification units.',
 150000.00, 112400.00, 'water.jpg'),

('Child Education Fund',
 'Sponsoring underprivileged children\'s education from primary to higher secondary level — books, uniforms, digital devices, and teacher stipends.',
 200000.00, 163800.00, 'education.jpg'),

('Women Empowerment',
 'Skill-development workshops, micro-finance loans, and legal aid for rural women to achieve financial independence and break cycles of poverty.',
 100000.00, 74500.00, 'women.jpg'),

('Food Security Program',
 'Daily nutritious meals for 10,000 malnourished children and mobile food banks reaching isolated elderly communities every week.',
 80000.00, 51200.00, 'food.jpg'),

('Medical Aid Camps',
 'Free health check-ups, essential medicines, surgeries, and mental health counselling for people with zero access to healthcare.',
 120000.00, 89700.00, 'medical.jpg'),

('Reforestation Drive',
 'Planting 1 million native trees over 3 years to restore degraded forests, improve biodiversity, and offset 40,000 tons of CO₂.',
 60000.00, 33100.00, 'trees.jpg');

-- -------------------------------------------------------
-- Seed: Testimonials
-- -------------------------------------------------------
INSERT INTO testimonials (author_name, author_role, content, avatar_initials, rating) VALUES
('Priya Ramaswamy',  'Volunteer, 3 years',
 'HopeHarbor changed my perspective on giving back. The transparency in fund usage and the real impact I witnessed in the villages is something no bank statement can replicate.',
 'PR', 5),

('Dr. Arjun Mehta',  'Donor & Medical Partner',
 'As a physician, I needed to trust where my money went. HopeHarbor\'s quarterly impact reports and site visits gave me complete confidence. The medical camps saved lives I can count by name.',
 'AM', 5),

('Lakshmi Devi',     'Beneficiary – Women Empowerment',
 'The sewing workshop and small loan from HopeHarbor helped me start my own tailoring shop. Today I employ four other women from my village. I am proof that one act of kindness multiplies.',
 'LD', 5),

('Rajan Pillai',     'Corporate CSR Partner',
 'Our company channelled ₹20 lakhs through HopeHarbor\'s Child Education Fund. The detailed utilisation report and school visits we conducted confirmed every rupee was in the right hands.',
 'RP', 5),

('Anitha Suresh',    'School Teacher & Volunteer',
 'I have watched children arrive hungry and leave with full stomachs and new textbooks. HopeHarbor\'s food and education programs in my district have transformed attendance rates completely.',
 'AS', 5);

-- -------------------------------------------------------
-- Seed: Sample Donations (for progress bars)
-- -------------------------------------------------------
INSERT INTO donations (donor_name, donor_email, amount, cause, payment_ref) VALUES
('Arun Kumar',   'arun@example.com',   5000.00, 'Clean Water Initiative',  'PAY001'),
('Sneha Iyer',   'sneha@example.com',  2500.00, 'Child Education Fund',    'PAY002'),
('Vikram Nair',  'vikram@example.com', 10000.00,'Women Empowerment',       'PAY003'),
('Meena Raj',    'meena@example.com',  1500.00, 'Food Security Program',   'PAY004'),
('Suresh Babu',  'suresh@example.com', 7500.00, 'Medical Aid Camps',       'PAY005');

SELECT 'Database setup complete!' AS status;
