<?php
require_once '../config.php';

$base_path  = '../';
$page_title = 'Edit User';
$active_nav = 'users';

$message      = '';
$message_type = '';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$user_id = (int)$_GET['id'];
$result  = $conn->query("SELECT * FROM users WHERE user_id = $user_id");

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];
    $status   = $_POST['status'];

    if (empty($email) || empty($role) || empty($status)) {
        $message      = "Email, role, and status are required.";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message      = "Invalid email address format.";
        $message_type = "error";
    } elseif (!empty($password) && strlen($password) < 6) {
        $message      = "Password must be at least 6 characters.";
        $message_type = "error";
    } else {
        $check = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $check->bind_param("si", $email, $user_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message      = "Another account with this email already exists.";
            $message_type = "error";
            $check->close();
        } else {
            $check->close();

            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET email=?, password_hash=?, role=?, status=? WHERE user_id=?");
                $stmt->bind_param("ssssi", $email, $hash, $role, $status, $user_id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET email=?, role=?, status=? WHERE user_id=?");
                $stmt->bind_param("sssi", $email, $role, $status, $user_id);
            }

            if ($stmt->execute()) {
                $message      = "User updated successfully.";
                $message_type = "success";
                $result = $conn->query("SELECT * FROM users WHERE user_id = $user_id");
                $user   = $result->fetch_assoc();
            } else {
                $message      = "Error updating user. Please try again.";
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
                <h2>Edit User</h2>
                <p>Update account details for <?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <a href="index.php" class="btn btn-secondary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 11H7.83L13.42 5.41L12 4L4 12L12 20L13.41 18.59L7.83 13H20V11Z" fill="currentColor"/>
                </svg>
                Back to Users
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
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" minlength="6"
                           placeholder="Leave blank to keep current password">
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="">Select Role</option>
                        <option value="Student"    <?php echo $user['role'] === 'Student'    ? 'selected' : ''; ?>>Student</option>
                        <option value="Instructor" <?php echo $user['role'] === 'Instructor' ? 'selected' : ''; ?>>Instructor</option>
                        <option value="Admin"      <?php echo $user['role'] === 'Admin'      ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="">Select Status</option>
                        <option value="Active"   <?php echo $user['status'] === 'Active'   ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo $user['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 3H5C3.89 3 3 3.9 3 5V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V7L17 3ZM19 19H5V5H16.17L19 7.83V19ZM12 12C10.34 12 9 13.34 9 15C9 16.66 10.34 18 12 18C13.66 18 15 16.66 15 15C15 13.34 13.66 12 12 12ZM6 6H15V10H6V6Z" fill="currentColor"/>
                        </svg>
                        Update User
                    </button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>

<?php include '../includes/footer.php'; ?>
