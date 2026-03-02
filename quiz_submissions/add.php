<?php
require_once '../config.php';

$base_path  = '../';
$page_title = 'Add Submission';
$active_nav = 'quiz';

$message      = '';
$message_type = '';
$user_id      = 0;
$lesson_id    = 0;
$score        = '';
$feedback     = '';

$students = $conn->query("SELECT user_id, email FROM users WHERE role = 'Student' AND status = 'Active' ORDER BY email");
$lessons  = $conn->query("SELECT l.lesson_id, l.title, c.title AS course_title FROM lessons l LEFT JOIN courses c ON l.course_id = c.course_id WHERE l.content_type = 'Quiz' ORDER BY c.title, l.order_index");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id   = (int)$_POST['user_id'];
    $lesson_id = (int)$_POST['lesson_id'];
    $score     = trim($_POST['score']);
    $feedback  = trim($_POST['feedback']);

    if (empty($user_id) || empty($lesson_id)) {
        $message      = "Student and lesson are required.";
        $message_type = "error";
    } elseif ($score !== '' && ((float)$score < 0 || (float)$score > 100)) {
        $message      = "Score must be between 0 and 100.";
        $message_type = "error";
    } else {
        $score_val = $score !== '' ? (float)$score : null;
        $stmt = $conn->prepare("INSERT INTO quiz_submissions (user_id, lesson_id, score, feedback) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iids", $user_id, $lesson_id, $score_val, $feedback);

        if ($stmt->execute()) {
            $message      = "Submission recorded successfully.";
            $message_type = "success";
            $user_id = $lesson_id = 0;
            $score = $feedback = '';
        } else {
            $message      = "Error recording submission. Please try again.";
            $message_type = "error";
        }
        $stmt->close();
    }
}
?>
<?php include '../includes/header.php'; ?>

        <div class="page-hdr">
            <div class="page-hdr-left">
                <h2>Add Quiz Submission</h2>
                <p>Record a student quiz result</p>
            </div>
            <a href="index.php" class="btn btn-secondary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 11H7.83L13.42 5.41L12 4L4 12L12 20L13.41 18.59L7.83 13H20V11Z" fill="currentColor"/>
                </svg>
                Back to Submissions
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
                </div>

                <div class="form-group">
                    <label for="lesson_id">Quiz Lesson</label>
                    <select id="lesson_id" name="lesson_id" required>
                        <option value="">Select Quiz Lesson</option>
                        <?php if ($lessons && $lessons->num_rows > 0): ?>
                            <?php while ($l = $lessons->fetch_assoc()): ?>
                                <option value="<?php echo $l['lesson_id']; ?>"
                                        <?php echo $lesson_id == $l['lesson_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($l['course_title'] . ' — ' . $l['title']); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No quiz lessons available</option>
                        <?php endif; ?>
                    </select>
                    <small>Only lessons with content type "Quiz" are listed.</small>
                </div>

                <div class="form-group">
                    <label for="score">Score (%)</label>
                    <input type="number" id="score" name="score"
                           min="0" max="100" step="0.01"
                           value="<?php echo htmlspecialchars($score); ?>"
                           placeholder="Leave blank if not yet graded">
                    <small>Enter a value between 0 and 100, or leave blank for ungraded.</small>
                </div>

                <div class="form-group">
                    <label for="feedback">Feedback</label>
                    <textarea id="feedback" name="feedback" rows="4"
                              placeholder="Optional instructor feedback..."><?php echo htmlspecialchars($feedback); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 3H5C3.89 3 3 3.9 3 5V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V7L17 3ZM19 19H5V5H16.17L19 7.83V19ZM12 12C10.34 12 9 13.34 9 15C9 16.66 10.34 18 12 18C13.66 18 15 16.66 15 15C15 13.34 13.66 12 12 12ZM6 6H15V10H6V6Z" fill="currentColor"/>
                        </svg>
                        Record Submission
                    </button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>

<?php include '../includes/footer.php'; ?>
