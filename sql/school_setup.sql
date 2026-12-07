-- Database and table used by the PHP examples in php/database/
CREATE DATABASE IF NOT EXISTS school;
USE school;

CREATE TABLE IF NOT EXISTS student (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    address VARCHAR(100),
    salary FLOAT
);

INSERT INTO student (name, address, salary) VALUES
    ('Suresh', 'Biratnagar', 2000),
    ('Khilan', 'Kathmandu', 15000);
