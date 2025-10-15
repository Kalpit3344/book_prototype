-- BookVerse Database Schema
-- Run this SQL script to create the required database and tables

-- Create database (if it doesn't exist)
CREATE DATABASE IF NOT EXISTS bookverse_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookverse_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NULL,
    rating TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT NOT NULL,
    upvotes INT DEFAULT 0,
    review_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_rating (rating),
    INDEX idx_review_date (review_date),
    INDEX idx_upvotes (upvotes)
) ENGINE=InnoDB;

-- Votes table (for tracking individual votes)
CREATE TABLE IF NOT EXISTS votes (
    vote_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    review_id INT NOT NULL,
    vote_type ENUM('upvote', 'downvote') DEFAULT 'upvote',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (review_id) REFERENCES reviews(review_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_review_vote (user_id, review_id),
    INDEX idx_user_id (user_id),
    INDEX idx_review_id (review_id)
) ENGINE=InnoDB;

-- Insert sample data (optional)
INSERT INTO users (name, email, password_hash) VALUES 
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Admin User', 'admin@bookverse.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample reviews
INSERT INTO reviews (user_id, book_title, author, rating, review_text, upvotes) VALUES 
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', 5, 'A masterpiece of American literature. The prose is beautiful and the story is timeless.', 3),
(1, 'To Kill a Mockingbird', 'Harper Lee', 5, 'An important book that everyone should read. The themes of justice and morality are still relevant today.', 5),
(2, '1984', 'George Orwell', 4, 'Disturbing and thought-provoking. A warning about totalitarianism that feels more relevant than ever.', 2),
(2, 'Pride and Prejudice', 'Jane Austen', 4, 'A classic romance with witty dialogue and memorable characters. Elizabeth Bennet is one of my favorite heroines.', 1),
(3, 'The Catcher in the Rye', 'J.D. Salinger', 3, 'I can see why this book is controversial. Holden is not a likable character, but the writing style is unique.', 0);

-- Sample votes
INSERT INTO votes (user_id, review_id, vote_type) VALUES 
(2, 1, 'upvote'),
(3, 1, 'upvote'),
(1, 2, 'upvote'),
(3, 2, 'upvote'),
(1, 3, 'upvote'),
(2, 4, 'upvote');

-- Update upvotes count to match actual votes
UPDATE reviews r SET upvotes = (
    SELECT COUNT(*) FROM votes v 
    WHERE v.review_id = r.review_id AND v.vote_type = 'upvote'
);
