CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255),
  role ENUM('student', 'admin'),
  program VARCHAR(100)
);

CREATE TABLE excuse_letters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  program VARCHAR(100),
  reason TEXT,
  status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
  submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
