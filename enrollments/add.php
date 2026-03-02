<?php
require_once '../config.php';

$base_path  = '../';
$page_title = 'Add Enrollment';
$active_nav = 'enrollments';

$message      = '';
$message_type = '';
$user_id      = 0;
$course_id    = 0;
$progress     = 0;
$status       = '';

$students = $conn->query("SELECT user_id, email FROM users WHERE role = 'Student' AND status = 'Active' ORDER BY email");
$courses  = $conn->query("SELECT course_id, title FROM courses WHERE status = 'Published' ORDER BY title");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id   = (int)$_POST['user_id'];
    $course_id = (int)$_POST['course_id'];
    $progress  = max(0, min(100, (float)$_POST['progress_percent']));
    $status    = $_POST['status'];

    if (empty($user_id) || empty($course_id) || empty($status)) {
        $message      = "Student, course, and status are required.";
        $message_type = "error";
    } else {
        $check = $conn->prepare("SELECT enrollment_id FROM enrollments WHERE user_id = ? AND course_id = ?");
        $check->bind_param("ii", $user_id, $course_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message      = "This student is already enrolled in the selected course.";
            $message_type = "error";
            $check->close();
        } else {
            $check->close();
            $stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id, progress_percent, status) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iids", $user_id, $course_id, $progress, $status);

            if ($stmt->execute()) {
                $message      = "Enrollment created successfully.";
                $message_type = "success";
                $user_id = $course_id = $progress = 0;
                $status  = '';
            } else {
                $message      = "Error creating enrollment. Please try again.";
                $message_type = "error";
            }
            $stmt->close();
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

        <div class="page-hdr">
            <div class="page-hdr-left">
                <h2>Add Enrollment</h2>
                <p>Enroll a student in a published course</p>
            </div>
            <a href="index.php" class="btn btn-secondary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 11H7.83L13.42 5.41L12 4L4 12L12 20L13.41 18.59L7.83 13H20V11Z" fill="currentColor"/>
                </svg>
                Back to Enrollments
            </a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php if ($message_type === 'success'): ?>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM10 17L5 12L6.41 10.59L10 14.17L17.59 6.58L19 8L10 17Z" fill="currentColor"/>
                    </svg>
                <?php else: ?>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="currentColor"/>
                    </svg>
                <?php endif; ?>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="form-wrap">
            <form method="POST" action="">

                <div class="form-group">
                    <label for="user_id">Student</label>
                    <select id="user_id" name="user_id" required>
                        <option value="">Select Student</option>
                        <?php if ($students && $students->num_rows > 0): ?>
                            <?php while ($s = $students->fetch_assoc()): ?>
                                <option value="<?php echo $s['user_id']; ?>"
                                        <?php echo $user_id == $s['user_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($s['email']); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No active students available</option>
                        <?php endif; ?>
                    </select>
                    <small>Only active student accounts are listed.</small>
                </div>

                <div class="form-group">
                    <label for="course_id">Course</label>
                    <select id="course_id" name="course_id" required>
                        <option value="">Select Course</option>
                        <?php if ($courses && $courses->num_rows > 0): ?>
                            <?php while ($c = $courses->fetch_assoc()): ?>
                                <option value="<?php echo $c['course_id']; ?>"
                                        <?php echo $course_id == $c['course_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['title']); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No published courses available</option>
                        <?php endif; ?>
                    </select>
                    <small>Only published courses are listed.</small>
                </div>

                <div class="form-group">
                    <label for="progress_percent">Progress (%)</label>
                    <input type="number" id="progress_percent" name="progress_percent"
                           min="0" max="100" step="0.01"
                           value="<?php echo $progress; ?>">
                    <small>Enter a value between 0 and 100.</small>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="">Select Status</option>
                        <option value="Ongoing"   <?php echo $status === 'Ongoing'   ? 'selected' : ''; ?>>Ongoing</option>
                        <option value="Completed" <?php echo $status === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 3H5C3.89 3 3 3.9 3 5V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V7L17 3ZM19 19H5V5H16.17L19 7.83V19ZM12 12C10.34 12 9 13.34 9 15C9 16.66 10.34 18 12 18C13.66 18 15 16.66 15 15C15 13.34 13.66 12 12 12ZM6 6H15V10H6V6Z" fill="currentColor"/>
                        </svg>
                        Create Enrollment
                    </button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>

<?php include '../includes/footer.php'; ?>
