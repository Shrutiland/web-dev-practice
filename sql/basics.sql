-- DDL: create a table
CREATE TABLE student (
    Roll_no INT,
    Name VARCHAR(30),
    Address VARCHAR(50)
);

-- DML: insert a row
INSERT INTO student VALUES (101, 'Hira', 'Kathmandu');

-- Table with a primary key and constraints
CREATE TABLE teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    address VARCHAR(255),
    class VARCHAR(50) NOT NULL
);

SHOW TABLES;
DESC teachers;

INSERT INTO teachers (name, address, class) VALUES ('Ram', 'Kathmandu', 'Ten');

-- Change the structure of a table
ALTER TABLE teachers DROP COLUMN class;
ALTER TABLE teachers ADD COLUMN salary FLOAT(2);

-- Update a value
UPDATE teachers SET salary = 1000 WHERE id = 1;

-- Insert multiple rows
INSERT INTO teachers (name, address, salary) VALUES
    ('Hari', 'Sinamangal', 2000),
    ('Manoj', 'Illam', 1500),
    ('Shakti', 'Baneshwor', 500);
