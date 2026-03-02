<?php
require_once '../config.php';

$base_path  = '../';
$page_title = 'Edit Submission';
$active_nav = 'quiz';

$message      = '';
$message_type = '';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$submission_id = (int)$_GET['id'];
$result        = $conn->query("
    SELECT qs.*, u.email AS student_email, l.title AS lesson_title, c.title AS course_title
    FROM   quiz_submissions qs
    LEFT JOIN users   u ON qs.user_id   = u.user_id
    LEFT JOIN lessons l ON qs.lesson_id = l.lesson_id
    LEFT JOIN courses c ON l.course_id  = c.course_id
    WHERE  qs.submission_id = $submission_id
");

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$submission = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score    = trim($_POST['score']);
    $feedback = trim($_POST['feedback']);

    if ($score !== '' && ((float)$score < 0 || (float)$score > 100)) {
        $message      = "Score must be between 0 and 100.";
        $message_type = "error";
    } else {
        $score_val = $score !== '' ? (float)$score : null;
        $stmt = $conn->prepare("UPDATE quiz_submissions SET score=?, feedback=? WHERE submission_id=?");
        $stmt->bind_param("dsi", $score_val, $feedback, $submission_id);

        if ($stmt->execute()) {
            $message      = "Submission updated successfully.";
            $message_type = "success";
            $submission['score']    = $score_val;
            $submission['feedback'] = $feedback;
        } else {
            $message      = "Error updating submission. Please try again.";
            $message_type = "error";
        }
        $stmt->close();
    }
}
?>
<?php include '../includes/header.php'; ?>

        <div class="page-hdr">
            <div class="page-hdr-left">
                <h2>Edit Submission</h2>
                <p>Update score and feedback for this quiz submission</p>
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
                    <label>Student</label>
                    <input type="text" value="<?php echo htmlspecialchars($submission['student_email'] ?? '—'); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Lesson</label>
                    <input type="text"
                           value="<?php echo htmlspecialchars(($submission['course_title'] ?? '') . ' — ' . ($submission['lesson_title'] ?? '—')); ?>"
                           disabled>
                </div>

                <div class="form-group">
                    <label>Submitted</label>
                    <input type="text" value="<?php echo date('F j, Y \a\t g:i A', strtotime($submission['created_at'])); ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="score">Score (%)</label>
                    <input type="number" id="score" name="score"
                           min="0" max="100" step="0.01"
                           value="<?php echo $submission['score'] !== null ? htmlspecialchars($submission['score']) : ''; ?>"
                           placeholder="Leave blank for ungraded">
                    <small>Enter a value between 0 and 100, or leave blank for ungraded.</small>
                </div>

                <div class="form-group">
                    <label for="feedback">Feedback</label>
                    <textarea id="feedback" name="feedback" rows="5"
                              placeholder="Optional instructor feedback..."><?php echo htmlspecialchars($submission['feedback'] ?? ''); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 3H5C3.89 3 3 3.9 3 5V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V7L17 3ZM19 19H5V5H16.17L19 7.83V19ZM12 12C10.34 12 9 13.34 9 15C9 16.66 10.34 18 12 18C13.66 18 15 16.66 15 15C15 13.34 13.66 12 12 12ZM6 6H15V10H6V6Z" fill="currentColor"/>
                        </svg>
                        Update Submission
                    </button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>

<?php include '../includes/footer.php'; ?>
