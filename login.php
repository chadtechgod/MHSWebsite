<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/flash.php';

// Redirect if already logged in
if (!empty($_SESSION['user_id'])) {
    header('Location: /upload.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $pdo  = get_db();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        set_flash('Login successful!', 'success');

        $next = $_GET['next'] ?? '/upload.php';
        // Validate redirect is a local path
        if (!str_starts_with($next, '/') || str_starts_with($next, '//')) {
            $next = '/upload.php';
        }
        header('Location: ' . $next);
        exit;
    } else {
        set_flash('Invalid username or password', 'error');
    }
}

$page_title = 'Admin Login - ' . SITE_NAME;
include 'includes/header.php';
?>

<section class="login-section">
    <div class="login-container">
        <div class="login-card">
            <h2>Admin Login</h2>
            <p class="login-subtitle">Please log in to upload content</p>

            <form action="/login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus placeholder="Enter username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter password">
                </div>

                <button type="submit" class="btn btn-primary btn-large btn-block">Log In</button>
            </form>

            <div class="login-info">
                <p><strong>Default Credentials:</strong></p>
                <p>Username: <code>admin</code></p>
                <p>Password: <code>admin123</code></p>
                <p class="warning-text">Please change these credentials in production!</p>
            </div>

            <div class="login-footer">
                <p><a href="/index.php">Back to Home</a></p>
            </div>
        </div>
    </div>
</section>

<style>
.login-section {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
    padding: 2rem 0;
}
.login-container {
    width: 100%;
    max-width: 450px;
}
.login-card {
    background: var(--white);
    padding: 3rem 2.5rem;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}
.login-card h2 {
    color: var(--primary-color);
    text-align: center;
    margin-bottom: 0.5rem;
    font-size: 2rem;
}
.login-subtitle {
    text-align: center;
    color: var(--gray-medium);
    margin-bottom: 2rem;
}
.btn-block {
    width: 100%;
    margin-top: 1rem;
}
.login-info {
    margin-top: 2rem;
    padding: 1.5rem;
    background-color: var(--bg-color);
    border-radius: 8px;
    border-left: 4px solid var(--accent-color);
}
.login-info p {
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}
.login-info code {
    background-color: var(--white);
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
    color: var(--primary-color);
}
.warning-text {
    color: var(--error);
    font-weight: bold;
    margin-top: 1rem;
}
.login-footer {
    text-align: center;
    margin-top: 1.5rem;
}
.login-footer a {
    color: var(--primary-color);
    text-decoration: none;
}
.login-footer a:hover {
    text-decoration: underline;
}
</style>

<?php include 'includes/footer.php'; ?>
