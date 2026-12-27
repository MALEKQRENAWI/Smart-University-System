CREATE DATABASE IF NOT EXISTS smart_university CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_university;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 student_number VARCHAR(40) NOT NULL UNIQUE,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('student','admin') NOT NULL DEFAULT 'student',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS courses (
 id INT AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(20) NOT NULL UNIQUE,
 title VARCHAR(150) NOT NULL,
 description TEXT,
 instructor VARCHAR(120) NOT NULL,
 credit_hours TINYINT NOT NULL DEFAULT 3
);

CREATE TABLE IF NOT EXISTS enrollments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 course_id INT NOT NULL,
 enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_enrollment (user_id, course_id),
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS grades (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 course_id INT NOT NULL,
 grade VARCHAR(3) NOT NULL,
 semester VARCHAR(40) NOT NULL,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS schedules (
 id INT AUTO_INCREMENT PRIMARY KEY,
 course_id INT NOT NULL,
 day_name VARCHAR(15) NOT NULL,
 start_time TIME NOT NULL,
 end_time TIME NOT NULL,
 room VARCHAR(30) NOT NULL,
 FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

INSERT IGNORE INTO courses(code,title,description,instructor,credit_hours) VALUES
('WEB101','Web Applications','Learn the foundations of modern web application development.','Dr. Yousef',3),
('DB102','Database Systems','Design, query and manage relational databases.','Dr. Ahmad',3),
('SE103','Software Engineering','Explore software development processes and requirements.','Dr. Lina',3),
('NET104','Computer Networks','Understand network architecture and communication.','Dr. Omar',3),
('AI105','Introduction to Artificial Intelligence','An introduction to intelligent systems and AI concepts.','Dr. Sara',3);

INSERT IGNORE INTO schedules(course_id,day_name,start_time,end_time,room)
SELECT id,'Sunday','09:00:00','10:30:00','Room 204' FROM courses WHERE code='WEB101';
INSERT IGNORE INTO schedules(course_id,day_name,start_time,end_time,room)
SELECT id,'Monday','11:00:00','12:30:00','Room 112' FROM courses WHERE code='DB102';
INSERT IGNORE INTO schedules(course_id,day_name,start_time,end_time,room)
SELECT id,'Wednesday','10:00:00','11:30:00','Room 305' FROM courses WHERE code='SE103';
