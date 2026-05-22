-- ============================================
-- Adventure Park - Database Setup
-- Database: adventure_park
-- ============================================

CREATE DATABASE IF NOT EXISTS adventure_park
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE adventure_park;

-- -----------------------------------------------
-- Table: users
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100)  NOT NULL,
  email       VARCHAR(150)  NOT NULL UNIQUE,
  phone       VARCHAR(20)   DEFAULT NULL,
  password    VARCHAR(255)  NOT NULL,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------
-- Table: bookings
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS bookings (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  user_id         INT           DEFAULT NULL,
  name            VARCHAR(100)  NOT NULL,
  email           VARCHAR(150)  NOT NULL,
  phone           VARCHAR(20)   DEFAULT NULL,
  address         TEXT          DEFAULT NULL,
  visit_date      DATE          DEFAULT NULL,
  rides           JSON          DEFAULT NULL,
  total_amount    DECIMAL(10,2) DEFAULT 0.00,
  payment_method  VARCHAR(50)   DEFAULT NULL,
  created_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
