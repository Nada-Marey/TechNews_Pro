CREATE DATABASE IF NOT EXISTS tech_news_portal
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tech_news_portal;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('published', 'draft') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

INSERT INTO categories (name) VALUES
('Programming'),
('Technology'),
('Artificial Intelligence');

INSERT INTO posts (category_id, title, content, status) VALUES
(1, 'Learn PHP Basics', 'PHP is a server-side programming language used to build dynamic websites. It can receive form data, work with databases and generate HTML pages.', 'published'),
(2, 'The Future of Technology', 'Technology is changing our daily lives. New tools help people communicate, learn and solve problems.', 'published'),
(3, 'AI in Education', 'Artificial Intelligence can support education by helping students explore topics, organize information and practice new skills.', 'published'),
(1, 'Introduction to MySQL', 'MySQL is a relational database management system. It stores information in tables that can be connected using keys.', 'published');
