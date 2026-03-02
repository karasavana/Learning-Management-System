<?php
require_once '../config.php';

$base_path  = '../';
$page_title = 'Quiz Submissions';
$active_nav = 'quiz';

$message      = '';
$message_type = '';

if (isset($_GET['delete'])) {
    $submission_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM quiz_submissions WHERE submission_id = $submission_id");
    $message      = "Submission deleted successfully.";
    $message_type = "success";
}

$submissions = $conn->query("
    SELECT qs.submission_id, qs.score, qs.feedback, qs.created_at,
           u.email  AS student_email,
           l.title  AS lesson_title
    FROM   quiz_submissions qs
    LEFT JOIN users   u ON qs.user_id   = u.user_id
    LEFT JOIN lessons l ON qs.lesson_id = l.lesson_id
    ORDER  BY qs.created_at DESC
");
?>
<?php include '../includes/header.php'; ?>

        <div class="page-hdr">
            <div class="page-hdr-left">
                <h2>Quiz Submissions</h2>
                <p>Review and manage student quiz results</p>
            </div>
            <a href="add.php" class="btn btn-primary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 13H13V19H11V13H5V11H11V5H13V11H19V13Z" fill="currentColor"/>
                </svg>
                Add Submission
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

        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Lesson</th>
                        <th>Score</th>
                        <th>Feedback</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($submissions && $submissions->num_rows > 0): ?>
                        <?php while ($qs = $submissions->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $qs['submission_id']; ?></td>
                                <td><?php echo htmlspecialchars($qs['student_email'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($qs['lesson_title'] ?? '—'); ?></td>
                                <td>
                                    <?php if ($qs['score'] !== null): ?>
                                        <?php
                                        $sc  = (float)$qs['score'];
                                        $cls = $sc >= 75 ? 'b-green' : ($sc >= 50 ? 'b-yellow' : 'b-red');
                                        ?>
                                        <span class="badge <?php echo $cls; ?>"><?php echo number_format($sc, 1); ?>%</span>
                                    <?php else: ?>
                                        <span class="badge b-gray">Ungraded</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($qs['feedback']): ?>
                                        <?php echo htmlspecialchars(mb_strimwidth($qs['feedback'], 0, 50, '...')); ?>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted)">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($qs['created_at'])); ?></td>
                                <td>
                                    <div class="act-btns">
                                        <a href="edit.php?id=<?php echo $qs['submission_id']; ?>" class="btn btn-sm btn-secondary">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 17.25V21H6.75L17.81 9.94L14.06 6.19L3 17.25ZM20.71 7.04C21.1 6.65 21.1 6.02 20.71 5.63L18.37 3.29C17.98 2.9 17.35 2.9 16.96 3.29L15.13 5.12L18.88 8.87L20.71 7.04Z" fill="currentColor"/>
                                            </svg>
                                            Edit
                                        </a>
                                        <a href="index.php?delete=<?php echo $qs['submission_id']; ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this submission?')">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6 19C6 20.1 6.9 21 8 21H16C17.1 21 18 20.1 18 19V7H6V19ZM19 4H15.5L14.5 3H9.5L8.5 4H5V6H19V4Z" fill="currentColor"/>
                                            </svg>
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="no-data">No quiz submissions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

<?php include '../includes/footer.php'; ?>
