CREATE DATABASE IF NOT EXISTS exam_db CHARACTER SET utf8mb4;
USE exam_db;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student');
CREATE TABLE exams(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NOT NULL,
  duration_min INT NOT NULL, is_published TINYINT NOT NULL DEFAULT 0);
CREATE TABLE questions(id INT AUTO_INCREMENT PRIMARY KEY, exam_id INT NOT NULL, question TEXT NOT NULL,
  opt_a VARCHAR(255) NOT NULL, opt_b VARCHAR(255) NOT NULL, opt_c VARCHAR(255) NOT NULL, opt_d VARCHAR(255) NOT NULL,
  correct ENUM('a','b','c','d') NOT NULL, FOREIGN KEY(exam_id) REFERENCES exams(id));
CREATE TABLE attempts(id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, exam_id INT NOT NULL,
  started_at DATETIME NOT NULL, submitted_at DATETIME NULL, score INT, total INT,
  UNIQUE(user_id,exam_id), FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(exam_id) REFERENCES exams(id));
CREATE TABLE answers(attempt_id INT NOT NULL, question_id INT NOT NULL, chosen ENUM('a','b','c','d') NULL,
  PRIMARY KEY(attempt_id,question_id), FOREIGN KEY(attempt_id) REFERENCES attempts(id),
  FOREIGN KEY(question_id) REFERENCES questions(id));

INSERT INTO exams VALUES(1,'Web Basics',5,1);
INSERT INTO questions(exam_id,question,opt_a,opt_b,opt_c,opt_d,correct) VALUES
(1,'What does HTML stand for?','HyperText Markup Language','HighText Machine Language','Hyper Transfer Markup Language','Home Tool Markup Language','a'),
(1,'Which SQL command reads data?','INSERT','SELECT','UPDATE','DELETE','b'),
(1,'Which AWS service provides managed MySQL?','S3','EC2','RDS','Lambda','c');
