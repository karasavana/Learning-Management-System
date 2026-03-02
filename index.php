<?php
require_once 'config.php';

$base_path  = '';
$page_title = 'Dashboard';
$active_nav = 'dashboard';

$stats = [];

$r = $conn->query("SELECT COUNT(*) AS n FROM users");
$stats['users'] = (int)$r->fetch_assoc()['n'];

$r = $conn->query("SELECT COUNT(*) AS n FROM courses");
$stats['courses'] = (int)$r->fetch_assoc()['n'];

$r = $conn->query("SELECT COUNT(*) AS n FROM lessons");
$stats['lessons'] = (int)$r->fetch_assoc()['n'];

$r = $conn->query("SELECT COUNT(*) AS n FROM enrollments");
$stats['enrollments'] = (int)$r->fetch_assoc()['n'];

$r = $conn->query("SELECT COUNT(*) AS n FROM quiz_submissions");
$stats['submissions'] = (int)$r->fetch_assoc()['n'];

$r = $conn->query("SELECT COUNT(*) AS n FROM enrollments WHERE status = 'Ongoing'");
$stats['active'] = (int)$r->fetch_assoc()['n'];

$recent_enrollments = $conn->query("
    SELECT e.progress_percent, e.status,
           u.email  AS student_email,
           c.title  AS course_title
    FROM   enrollments e
    LEFT JOIN users   u ON e.user_id   = u.user_id
    LEFT JOIN courses c ON e.course_id = c.course_id
    ORDER  BY e.created_at DESC
    LIMIT  5
");

$recent_submissions = $conn->query("
    SELECT qs.score, qs.created_at,
           u.email  AS student_email,
           l.title  AS lesson_title
    FROM   quiz_submissions qs
    LEFT JOIN users   u ON qs.user_id   = u.user_id
    LEFT JOIN lessons l ON qs.lesson_id = l.lesson_id
    ORDER  BY qs.created_at DESC
    LIMIT  5
");
?>
<?php include 'includes/header.php'; ?>

        <!-- Stat Cards -->
        <div class="stat-grid">

            <div class="stat-card">
                <div class="stat-icon si-blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 11C17.66 11 18.99 9.66 18.99 8C18.99 6.34 17.66 5 16 5C14.34 5 13 6.34 13 8C13 9.66 14.34 11 16 11ZM8 11C9.66 11 10.99 9.66 10.99 8C10.99 6.34 9.66 5 8 5C6.34 5 5 6.34 5 8C5 9.66 6.34 11 8 11ZM8 13C5.67 13 1 14.17 1 16.5V18H15V16.5C15 14.17 10.33 13 8 13ZM16 13C15.71 13 15.38 13.02 15.03 13.05C16.19 13.89 17 15.02 17 16.5V18H23V16.5C23 14.17 18.33 13 16 13Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="stat-body">
                    <span class="stat-num"><?php echo $stats['users']; ?></span>
                    <span class="stat-lbl">Total Users</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon si-green">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V4C20 2.9 19.1 2 18 2ZM9 4H11V9L10 8.25L9 9V4ZM18 20H6V4H7V13L10 10.75L13 13V4H18V20Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="stat-body">
                    <span class="stat-num"><?php echo $stats['courses']; ?></span>
                    <span class="stat-lbl">Total Courses</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon si-yellow">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2ZM16 18H8V16H16V18ZM16 14H8V12H16V14ZM13 9V3.5L18.5 9H13Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="stat-body">
                    <span class="stat-num"><?php echo $stats['lessons']; ?></span>
                    <span class="stat-lbl">Total Lessons</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon si-red">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 3L1 9L12 15L21 10.09V17H23V9L12 3ZM5 13.18V17.18L12 21L19 17.18V13.18L12 17L5 13.18Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="stat-body">
                    <span class="stat-num"><?php echo $stats['enrollments']; ?></span>
                    <span class="stat-lbl">Enrollments</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon si-purple">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM13 17H11V15H13V17ZM13 13H11C11 9.75 14 10 14 8C14 6.9 13.1 6 12 6C10.9 6 10 6.9 10 8H8C8 5.79 9.79 4 12 4C14.21 4 16 5.79 16 8C16 10.5 13 10.75 13 13Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="stat-body">
                    <span class="stat-num"><?php echo $stats['submissions']; ?></span>
                    <span class="stat-lbl">Quiz Submissions</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon si-teal">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="stat-body">
                    <span class="stat-num"><?php echo $stats['active']; ?></span>
                    <span class="stat-lbl">Active Enrollments</span>
                </div>
            </div>

        </div>

        <!-- Quick Actions -->
        <p class="section-lbl">Quick Actions</p>
        <div class="quick-grid">

            <a href="users/add.php" class="qa-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 12C17.21 12 19 10.21 19 8C19 5.79 17.21 4 15 4C12.79 4 11 5.79 11 8C11 10.21 12.79 12 15 12ZM6 10V7H4V10H1V12H4V15H6V12H9V10H6ZM15 14C12.33 14 7 15.34 7 18V20H23V18C23 15.34 17.67 14 15 14Z" fill="currentColor"/>
                </svg>
                Add User
            </a>

            <a href="courses/add.php" class="qa-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V4C20 2.9 19.1 2 18 2ZM9 4H11V9L10 8.25L9 9V4ZM18 20H6V4H7V13L10 10.75L13 13V4H18V20Z" fill="currentColor"/>
                </svg>
                Add Course
            </a>

            <a href="lessons/add.php" class="qa-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2ZM16 18H8V16H16V18ZM16 14H8V12H16V14ZM13 9V3.5L18.5 9H13Z" fill="currentColor"/>
                </svg>
                Add Lesson
            </a>

            <a href="enrollments/add.php" class="qa-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 13H13V19H11V13H5V11H11V5H13V11H19V13Z" fill="currentColor"/>
                </svg>
                Enroll Student
            </a>

            <a href="quiz_submissions/add.php" class="qa-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 3H5C3.89 3 3 3.9 3 5V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V7L17 3ZM19 19H5V5H16.17L19 7.83V19ZM12 12C10.34 12 9 13.34 9 15C9 16.66 10.34 18 12 18C13.66 18 15 16.66 15 15C15 13.34 13.66 12 12 12ZM6 6H15V10H6V6Z" fill="currentColor"/>
                </svg>
                Add Submission
            </a>

        </div>

        <!-- Recent Activity -->
        <div class="act-grid">

            <!-- Recent Enrollments -->
            <div class="card">
                <div class="card-head">
                    <h3>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 3L1 9L12 15L21 10.09V17H23V9L12 3ZM5 13.18V17.18L12 21L19 17.18V13.18L12 17L5 13.18Z" fill="currentColor"/>
                        </svg>
                        Recent Enrollments
                    </h3>
                    <a href="enrollments/" class="card-link">View All</a>
                </div>
                <?php if ($recent_enrollments && $recent_enrollments->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Progress</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent_enrollments->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['student_email']); ?></td>
                            <td><?php echo htmlspecialchars($row['course_title']); ?></td>
                            <td>
                                <div class="prog-wrap">
                                    <div class="prog-bar">
                                        <div class="prog-fill <?php echo (float)$row['progress_percent'] >= 100 ? 'done' : ''; ?>"
                                             style="width:<?php echo min(100, (float)$row['progress_percent']); ?>%"></div>
                                    </div>
                                    <span class="prog-lbl"><?php echo number_format((float)$row['progress_percent'], 1); ?>%</span>
                                </div>
                            </td>
                            <td>
                                <?php $cls = $row['status'] === 'Completed' ? 'b-green' : 'b-blue'; ?>
                                <span class="badge <?php echo $cls; ?>"><?php echo htmlspecialchars($row['status']); ?></span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p class="no-data">No enrollments recorded yet.</p>
                <?php endif; ?>
            </div>

            <!-- Recent Quiz Submissions -->
            <div class="card">
                <div class="card-head">
                    <h3>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z" fill="currentColor"/>
                        </svg>
                        Recent Quiz Submissions
                    </h3>
                    <a href="quiz_submissions/" class="card-link">View All</a>
                </div>
                <?php if ($recent_submissions && $recent_submissions->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Lesson</th>
                            <th>Score</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent_submissions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['student_email']); ?></td>
                            <td><?php echo htmlspecialchars($row['lesson_title']); ?></td>
                            <td>
                                <?php if ($row['score'] !== null): ?>
                                    <?php
                                    $sc  = (float)$row['score'];
                                    $cls = $sc >= 75 ? 'b-green' : ($sc >= 50 ? 'b-yellow' : 'b-red');
                                    ?>
                                    <span class="badge <?php echo $cls; ?>"><?php echo number_format($sc, 1); ?>%</span>
                                <?php else: ?>
                                    <span class="badge b-gray">Ungraded</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p class="no-data">No quiz submissions recorded yet.</p>
                <?php endif; ?>
            </div>

        </div>

<?php include 'includes/footer.php'; ?>
