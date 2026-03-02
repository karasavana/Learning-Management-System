<?php
require_once '../config.php';

$base_path  = '../';
$page_title = 'Add Lesson';
$active_nav = 'lessons';

$message      = '';
$message_type = '';
$title = $content_type = '';
$course_id   = 0;
$order_index = 0;

$courses = $conn->query("SELECT course_id, title FROM courses WHERE status = 'Published' ORDER BY title");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id    = (int)$_POST['course_id'];
    $title        = trim($_POST['title']);
    $content_type = $_POST['content_type'];
    $order_index  = (int)$_POST['order_index'];

    if (empty($course_id) || empty($title) || empty($content_type)) {
        $message      = "Course, title, and content type are required.";
        $message_type = "error";
    } elseif (strlen($title) > 255) {
        $message      = "Title must be 255 characters or fewer.";
        $message_type = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO lessons (course_id, title, content_type, order_index) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issi", $course_id, $title, $content_type, $order_index);

        if ($stmt->execute()) {
            $message      = "Lesson created successfully.";
            $message_type = "success";
            $title = $content_type = '';
            $course_id = $order_index = 0;
        } else {
            $message      = "Error creating lesson. Please try again.";
            $message_type = "error";
        }
        $stmt->close();
    }
}
?>
<?php include '../includes/header.php'; ?>

        <div class="page-hdr">
            <div class="page-hdr-left">
                <h2>Add New Lesson</h2>
                <p>Create a lesson within a published course</p>
            </div>
            <a href="index.php" class="btn btn-secondary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 11H7.83L13.42 5.41L12 4L4 12L12 20L13.41 18.59L7.83 13H20V11Z" fill="currentColor"/>
                </svg>
                Back to Lessons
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
                    <label for="title">Lesson Title</label>
                    <input type="text" id="title" name="title" required maxlength="255"
                           value="<?php echo htmlspecialchars($title); ?>"
                           placeholder="e.g. Introduction to HTML">
                </div>

                <div class="form-group">
                    <label for="content_type">Content Type</label>
                    <select id="content_type" name="content_type" required>
                        <option value="">Select Content Type</option>
                        <option value="Video" <?php echo $content_type === 'Video' ? 'selected' : ''; ?>>Video</option>
                        <option value="PDF"   <?php echo $content_type === 'PDF'   ? 'selected' : ''; ?>>PDF</option>
                        <option value="Quiz"  <?php echo $content_type === 'Quiz'  ? 'selected' : ''; ?>>Quiz</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="order_index">Order Index</label>
                    <input type="number" id="order_index" name="order_index" min="0"
                           value="<?php echo $order_index; ?>">
                    <small>Position of this lesson within the course (0 = first).</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 3H5C3.89 3 3 3.9 3 5V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V7L17 3ZM19 19H5V5H16.17L19 7.83V19ZM12 12C10.34 12 9 13.34 9 15C9 16.66 10.34 18 12 18C13.66 18 15 16.66 15 15C15 13.34 13.66 12 12 12ZM6 6H15V10H6V6Z" fill="currentColor"/>
                        </svg>
                        Create Lesson
                    </button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>

<?php include '../includes/footer.php'; ?>
