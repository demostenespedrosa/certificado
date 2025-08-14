-- Criação do banco e tabelas
CREATE DATABASE IF NOT EXISTS certificados_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE certificados_db;

-- Tabela de cursos
CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  workload_hours INT NOT NULL,
  syllabus TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de estudantes
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY (email)
) ENGINE=InnoDB;

-- Tabela de certificados
CREATE TABLE IF NOT EXISTS certificates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(32) NOT NULL,
  student_id INT NOT NULL,
  course_id INT NOT NULL,
  hours INT NOT NULL,
  issue_date DATE NOT NULL,
  issuer_name VARCHAR(255) NOT NULL,
  issuer_title VARCHAR(255) NOT NULL,
  status ENUM('valid','revoked') NOT NULL DEFAULT 'valid',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_code UNIQUE (code),
  CONSTRAINT fk_cert_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  CONSTRAINT fk_cert_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;
