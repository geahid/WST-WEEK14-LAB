-- synthetic data only
CREATE DATABASE IF NOT EXISTS school;
USE school;

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  course VARCHAR(40) NOT NULL,
  year_level TINYINT NOT NULL
);

INSERT INTO students (name, course, year_level) VALUES
('Student One','BSIT',1),('Student Two','BSIT',2),('Student Three','BSCS',1),
('Student Four','BSCS',3),('Student Five','BSIT',4),('Student Six','BSIS',2),
('Student Seven','BSIS',1),('Student Eight','BSIT',3),('Student Nine','BSCS',2),
('Student Ten','BSIT',1),('Student Eleven','BSIS',4),('Student Twelve','BSCS',1);
