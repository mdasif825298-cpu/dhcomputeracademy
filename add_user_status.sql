ALTER TABLE users ADD COLUMN status ENUM('active', 'blocked') DEFAULT 'active';
