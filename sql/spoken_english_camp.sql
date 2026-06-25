-- spoken_english_camp.sql
CREATE DATABASE IF NOT EXISTS spoken_english_camp;
USE spoken_english_camp;

CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL
);

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    age INT NOT NULL,
    educational_level VARCHAR(50),
    school_name VARCHAR(100),
    grade VARCHAR(20),
    parent_name VARCHAR(100),
    parent_phone VARCHAR(20),
    student_phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    english_level ENUM('Beginner','Intermediate','Advanced') NOT NULL,
    session ENUM('Morning','Afternoon','Evening') NOT NULL,
    emergency_contact VARCHAR(100),
    registration_date DATE NOT NULL,
    notes TEXT
);

CREATE TABLE teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    qualification VARCHAR(255),
    experience VARCHAR(255),
    photo VARCHAR(255) DEFAULT 'default.jpg'
);

CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE gallery (
    image_id INT AUTO_INCREMENT PRIMARY KEY,
    image_name VARCHAR(100),
    image_path VARCHAR(255) NOT NULL
);

CREATE TABLE announcements (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password, full_name) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Sample courses
INSERT INTO courses (course_name, description) VALUES
('Spoken English', 'Daily conversation practice to build fluency'),
('Grammar', 'Tenses, parts of speech, and sentence structure'),
('Vocabulary', 'Expand your word power for everyday use'),
('Proverbs', 'Common English proverbs with meanings'),
('Idioms', 'Understand and use idioms naturally'),
('Riddles', 'Fun riddles to sharpen thinking in English'),
('Pronunciation', 'Master sounds, stress, and intonation'),
('Listening Skills', 'Improve comprehension through audio exercises'),
('Public Speaking', 'Overcome fear and speak confidently'),
('Conversation Practice', 'Real-life role plays and dialogues');