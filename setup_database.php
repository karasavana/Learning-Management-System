<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'learning_management_system');

// Create connection (without selecting DB first)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
if ($conn->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci") === FALSE) {
    die("Error creating database: " . $conn->error);
}

$conn->select_db(DB_NAME);
$conn->set_charset("utf8mb4");

// ----------------------------------------------------------------
// Table definitions
// ----------------------------------------------------------------
$queries = [

    // Users
    "CREATE TABLE IF NOT EXISTS users (
        user_id       INT AUTO_INCREMENT PRIMARY KEY,
        email         VARCHAR(255) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role          ENUM('Admin','Instructor','Student') NOT NULL DEFAULT 'Student',
        status        ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
        created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",

    // Courses
    "CREATE TABLE IF NOT EXISTS courses (
        course_id     INT AUTO_INCREMENT PRIMARY KEY,
        title         VARCHAR(255) NOT NULL,
        description   TEXT,
        instructor_id INT DEFAULT NULL,
        status        ENUM('Draft','Published','Archived') NOT NULL DEFAULT 'Draft',
        created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (instructor_id) REFERENCES users(user_id) ON DELETE SET NULL
    ) ENGINE=InnoDB",

    // Lessons
    "CREATE TABLE IF NOT EXISTS lessons (
        lesson_id    INT AUTO_INCREMENT PRIMARY KEY,
        course_id    INT NOT NULL,
        title        VARCHAR(255) NOT NULL,
        content_type ENUM('Video','PDF','Quiz') NOT NULL,
        order_index  INT NOT NULL DEFAULT 0,
        created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
    ) ENGINE=InnoDB",

    // Enrollments
    "CREATE TABLE IF NOT EXISTS enrollments (
        enrollment_id    INT AUTO_INCREMENT PRIMARY KEY,
        user_id          INT NOT NULL,
        course_id        INT NOT NULL,
        progress_percent DECIMAL(5,2) DEFAULT 0.00,
        status           ENUM('Ongoing','Completed') NOT NULL DEFAULT 'Ongoing',
        created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_enrollment (user_id, course_id),
        FOREIGN KEY (user_id)   REFERENCES users(user_id)   ON DELETE CASCADE,
        FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
    ) ENGINE=InnoDB",

    // Quiz Submissions
    "CREATE TABLE IF NOT EXISTS quiz_submissions (
        submission_id INT AUTO_INCREMENT PRIMARY KEY,
        user_id       INT NOT NULL,
        lesson_id     INT NOT NULL,
        score         DECIMAL(5,2) DEFAULT NULL,
        feedback      TEXT,
        created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id)   REFERENCES users(user_id)   ON DELETE CASCADE,
        FOREIGN KEY (lesson_id) REFERENCES lessons(lesson_id) ON DELETE CASCADE
    ) ENGINE=InnoDB",
];

foreach ($queries as $sql) {
    if ($conn->query($sql) === FALSE) {
        die("Error creating table: " . $conn->error . "<br><pre>$sql</pre>");
    }
}

// ----------------------------------------------------------------
// Sample data (only if tables are empty)
// ----------------------------------------------------------------
$check = $conn->query("SELECT COUNT(*) as cnt FROM users");
if ($check->fetch_assoc()['cnt'] == 0) {

    // Sample users
    $users = [
        ['admin@lms.com',      password_hash('admin123',      PASSWORD_DEFAULT), 'Admin',      'Active'],
        ['instructor@lms.com', password_hash('instructor123', PASSWORD_DEFAULT), 'Instructor', 'Active'],
        ['student@lms.com',    password_hash('student123',    PASSWORD_DEFAULT), 'Student',    'Active'],
    ];

    $stmt = $conn->prepare("INSERT INTO users (email, password_hash, role, status) VALUES (?, ?, ?, ?)");
    foreach ($users as $u) {
        $stmt->bind_param("ssss", $u[0], $u[1], $u[2], $u[3]);
        $stmt->execute();
    }
    $stmt->close();

    // Get instructor ID
    $r = $conn->query("SELECT user_id FROM users WHERE role = 'Instructor' LIMIT 1");
    $instructor = $r->fetch_assoc();

    // Sample course
    $stmt = $conn->prepare("INSERT INTO courses (title, description, instructor_id, status) VALUES (?, ?, ?, ?)");
    $title = 'Introduction to Web Development';
    $desc  = 'Learn the fundamentals of HTML, CSS, and JavaScript in this beginner-friendly course.';
    $stat  = 'Published';
    $stmt->bind_param("ssis", $title, $desc, $instructor['user_id'], $stat);
    $stmt->execute();
    $course_id = $conn->insert_id;
    $stmt->close();

    // Sample lessons
    $lessons = [
        [$course_id, 'HTML Basics',          'Video', 1],
        [$course_id, 'CSS Fundamentals',     'PDF',   2],
        [$course_id, 'JavaScript Quiz',      'Quiz',  3],
    ];
    $stmt = $conn->prepare("INSERT INTO lessons (course_id, title, content_type, order_index) VALUES (?, ?, ?, ?)");
    foreach ($lessons as $l) {
        $stmt->bind_param("issi", $l[0], $l[1], $l[2], $l[3]);
        $stmt->execute();
    }
    $stmt->close();

    // Get student ID and quiz lesson ID
    $r = $conn->query("SELECT user_id FROM users WHERE role = 'Student' LIMIT 1");
    $student = $r->fetch_assoc();

    $r = $conn->query("SELECT lesson_id FROM lessons WHERE content_type = 'Quiz' LIMIT 1");
    $quiz_lesson = $r->fetch_assoc();

    // Sample enrollment
    $stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id, progress_percent, status) VALUES (?, ?, ?, ?)");
    $progress = 33.33;
    $estatus  = 'Ongoing';
    $stmt->bind_param("iids", $student['user_id'], $course_id, $progress, $estatus);
    $stmt->execute();
    $stmt->close();

    // Sample quiz submission
    $stmt = $conn->prepare("INSERT INTO quiz_submissions (user_id, lesson_id, score, feedback) VALUES (?, ?, ?, ?)");
    $score    = 85.00;
    $feedback = 'Good work! Review the CSS section for further improvement.';
    $stmt->bind_param("iids", $student['user_id'], $quiz_lesson['lesson_id'], $score, $feedback);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - EduLearn LMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div style="max-width:600px;margin:4rem auto;padding:2rem;background:#fff;border-radius:8px;border:1px solid #e2e8f0;box-shadow:0 4px 6px rgba(0,0,0,0.07);">
    <h2 style="color:#1a3a5c;margin-bottom:1rem;">Database Setup Complete</h2>
    <p style="color:#2d3748;margin-bottom:1.5rem;">
        All tables have been created and sample data has been loaded successfully.
    </p>
    <table style="width:100%;border-collapse:collapse;font-size:0.875rem;margin-bottom:1.5rem;">
        <thead>
            <tr style="background:#1a3a5c;color:#fff;">
                <th style="padding:0.6rem 1rem;text-align:left;">Account</th>
                <th style="padding:0.6rem 1rem;text-align:left;">Email</th>
                <th style="padding:0.6rem 1rem;text-align:left;">Password</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:0.6rem 1rem;">Admin</td>
                <td style="padding:0.6rem 1rem;">admin@lms.com</td>
                <td style="padding:0.6rem 1rem;">admin123</td>
            </tr>
            <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:0.6rem 1rem;">Instructor</td>
                <td style="padding:0.6rem 1rem;">instructor@lms.com</td>
                <td style="padding:0.6rem 1rem;">instructor123</td>
            </tr>
            <tr>
                <td style="padding:0.6rem 1rem;">Student</td>
                <td style="padding:0.6rem 1rem;">student@lms.com</td>
                <td style="padding:0.6rem 1rem;">student123</td>
            </tr>
        </tbody>
    </table>
    <a href="index.php" style="display:inline-block;padding:0.6rem 1.25rem;background:#0d7377;color:#fff;border-radius:4px;text-decoration:none;font-weight:500;">
        Go to Dashboard &rarr;
    </a>
</div>
</body>
</html>
