<?php
require_once '../config.php';

$base_path  = '../';
$page_title = 'Edit Course';
$active_nav = 'courses';

$message      = '';
$message_type = '';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$course_id = (int)$_GET['id'];
$result    = $conn->query("SELECT * FROM courses WHERE course_id = $course_id");

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$course      = $result->fetch_assoc();
$instructors = $conn->query("SELECT user_id, email FROM users WHERE role = 'Instructor' AND status = 'Active' ORDER BY email");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title         = trim($_POST['title']);
    $description   = trim($_POST['description']);
    $instructor_id = (int)$_POST['instructor_id'];
    $status        = $_POST['status'];

    if (empty($title) || empty($status)) {
        $message      = "Title and status are required.";
        $message_type = "error";
    } elseif (strlen($title) > 255) {
        $message      = "Title must be 255 characters or fewer.";
        $message_type = "error";
    } else {
        $ins  = $instructor_id > 0 ? $instructor_id : null;
        $stmt = $conn->prepare("UPDATE courses SET title=?, description=?, instructor_id=?, status=? WHERE course_id=?");
        $stmt->bind_param("ssisi", $title, $description, $ins, $status, $course_id);

        if ($stmt->execute()) {
            $message      = "Course updated successfully.";
            $message_type = "success";
            $result = $conn->query("SELECT * FROM courses WHERE course_id = $course_id");
            $course = $result->fetch_assoc();
        } else {
            $message      = "Error updating course. Please try again.";
            $message_type = "error";
        }
        $stmt->close();
    }
}
?>
<?php include '../includes/header.php'; ?>

        <div class="page-hdr">
            <div class="page-hdr-left">
                <h2>Edit Course</h2>
                <p>Update details for: <?php echo htmlspecialchars($course['title']); ?></p>
            </div>
            <a href="index.php" class="btn btn-secondary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 11H7.83L13.42 5.41L12 4L4 12L12 20L13.41 18.59L7.83 13H20V11Z" fill="currentColor"/>
                </svg>
                Back to Courses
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
                    <label for="title">Course Title</label>
                    <input type="text" id="title" name="title" required maxlength="255"
                           value="<?php echo htmlspecialchars($course['title']); ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($course['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="instructor_id">Instructor</label>
                    <select id="instructor_id" name="instructor_id">
                        <option value="0">No Instructor Assigned</option>
                        <?php if ($instructors && $instructors->num_rows > 0): ?>
                            <?php while ($inst = $instructors->fetch_assoc()): ?>
                                <option value="<?php echo $inst['user_id']; ?>"
                                        <?php echo $course['instructor_id'] == $inst['user_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($inst['email']); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                    <small>Only active instructors are listed.</small>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="">Select Status</option>
                        <option value="Draft"     <?php echo $course['status'] === 'Draft'     ? 'selected' : ''; ?>>Draft</option>
                        <option value="Published" <?php echo $course['status'] === 'Published' ? 'selected' : ''; ?>>Published</option>
                        <option value="Archived"  <?php echo $course['status'] === 'Archived'  ? 'selected' : ''; ?>>Archived</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 3H5C3.89 3 3 3.9 3 5V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V7L17 3ZM19 19H5V5H16.17L19 7.83V19ZM12 12C10.34 12 9 13.34 9 15C9 16.66 10.34 18 12 18C13.66 18 15 16.66 15 15C15 13.34 13.66 12 12 12ZM6 6H15V10H6V6Z" fill="currentColor"/>
                        </svg>
                        Update Course
                    </button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>

<?php include '../includes/footer.php'; ?>
