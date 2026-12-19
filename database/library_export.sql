CREATE DATABASE IF NOT EXISTS municipal_library
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE municipal_library;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS roles (
  id TINYINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT IGNORE INTO roles (id, name) VALUES
  (1, 'member'),
  (2, 'librarian');

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id TINYINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS books (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  copy_code VARCHAR(30) NOT NULL UNIQUE,
  title VARCHAR(180) NOT NULL,
  author VARCHAR(120) NOT NULL,
  isbn VARCHAR(20) NOT NULL,
  publication_year SMALLINT UNSIGNED NULL,
  status ENUM('available', 'reserved', 'loaned', 'maintenance') NOT NULL DEFAULT 'available',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservations (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  book_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  reserved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME NOT NULL,
  status ENUM('active', 'fulfilled', 'cancelled', 'expired') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_res_book FOREIGN KEY (book_id) REFERENCES books (id),
  CONSTRAINT fk_res_user FOREIGN KEY (user_id) REFERENCES users (id),
  INDEX idx_res_book_status (book_id, status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS loans (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  book_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  librarian_id INT UNSIGNED NOT NULL,
  borrowed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  due_at DATETIME NOT NULL,
  returned_at DATETIME NULL,
  status ENUM('active', 'returned', 'overdue') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_loan_book FOREIGN KEY (book_id) REFERENCES books (id),
  CONSTRAINT fk_loan_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_loan_librarian FOREIGN KEY (librarian_id) REFERENCES users (id),
  INDEX idx_loan_book_status (book_id, status)
) ENGINE=InnoDB;

INSERT IGNORE INTO books (copy_code, title, author, isbn, publication_year, status) VALUES
  ('LIB-0001', 'Clean Code', 'Robert C. Martin', '9780132350884', 2008, 'available'),
  ('LIB-0002', 'Java: The Complete Reference', 'Herbert Schildt', '9781260463415', 2021, 'available'),
  ('LIB-0003', 'Designing Data-Intensive Applications', 'Martin Kleppmann', '9781449373320', 2017, 'available');
