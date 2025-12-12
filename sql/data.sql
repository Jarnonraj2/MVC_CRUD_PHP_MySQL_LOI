-- Create database
CREATE DATABASE IF NOT EXISTS mvc_crud_db;
USE mvc_crud_db;

-- Create articles table
CREATE TABLE IF NOT EXISTS articles (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert demo data
INSERT INTO articles (title, content, author) VALUES
('Getting Started with PHP', 'PHP is a popular general-purpose scripting language that is especially suited to web development. Fast, flexible and pragmatic, PHP powers everything from your blog to the most popular websites in the world.', 'John Doe'),
('Understanding MVC Pattern', 'Model-View-Controller (MVC) is a software design pattern commonly used for developing user interfaces that divides the related program logic into three interconnected elements.', 'Jane Smith'),
('Database Design Best Practices', 'Good database design is a must to meet processing needs in SQL Server systems. A good design protects data integrity and eliminates redundancy.', 'Bob Johnson'),
('Introduction to SQL', 'SQL (Structured Query Language) is a standard language for storing, manipulating and retrieving data in databases. SQL is used to communicate with a database.', 'Alice Williams'),
('Web Development Fundamentals', 'Web development is the work involved in developing a website for the Internet or an intranet. Web development can range from developing a simple single static page to complex web applications.', 'Charlie Brown');
