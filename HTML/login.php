<?php
session_start();

// Use project DB connection
require_once __DIR__ . '/../db.php'; // provides $pdo

// Ensure admins table exists
$pdo->exec(
    'CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8'
);

// Ensure students table exists
$pdo->exec(
    'CREATE TABLE IF NOT EXISTS students (
        id VARCHAR(32) PRIMARY KEY,
        fname VARCHAR(100) NOT NULL,
        lname VARCHAR(100) NOT NULL,
        password_hash VARCHAR(255) NOT NULL DEFAULT \'\',
        gender VARCHAR(10),
        address VARCHAR(255),
        class VARCHAR(10),
        student_rank VARCHAR(10),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8'
);

// Check if student_rank column exists, if not add it
try {
    $pdo->query('SELECT student_rank FROM students LIMIT 1');
} catch (PDOException $e) {
    // Column doesn't exist, add it
    $pdo->exec('ALTER TABLE students ADD COLUMN student_rank VARCHAR(10) AFTER class');
}

// Seed default admin if missing
$stmt = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = ?');
$stmt->execute(['admin']);
$exists = (int) $stmt->fetchColumn() > 0;
if (!$exists) {
    $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $insert = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
    $insert->execute(['admin', $defaultPassword]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? (string) $_POST['password'] : '';

    if ($username === '' || $password === '') {
        header('Location: SignIn.htm?error=1');
        exit;
    }

    // 1) Try admin login
    $query = $pdo->prepare('SELECT username, password_hash FROM admins WHERE username = ? LIMIT 1');
    $query->execute([$username]);
    $admin = $query->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_username'] = $admin['username'];
        // Also set cookies so the HTML pages can initialize their JS session
        setcookie('role', 'admin', time() + 86400 * 7, '/');
        setcookie('admin_username', urlencode($admin['username']), time() + 86400 * 7, '/');
        $base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $dest = $base . '/dashboard.html';
        header('Location: ' . $dest);
        echo '<!DOCTYPE html><html><head><meta http-equiv="refresh" content="0; url=' . htmlspecialchars($dest, ENT_QUOTES) . '"></head><body>Redirecting to dashboard... <a href="' . htmlspecialchars($dest, ENT_QUOTES) . '">click here</a>.</body></html>';
        exit;
    }

    // 2) Try student login (username is student id, password = student's last name)
    $query = $pdo->prepare('SELECT id, fname, lname FROM students WHERE id = ? LIMIT 1');
    $query->execute([$username]);
    $student = $query->fetch(PDO::FETCH_ASSOC);

    if ($student && strcasecmp($password, $student['lname']) === 0) {
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['fname'] . ' ' . $student['lname'];
        // Cookies for JS pages
        setcookie('role', 'student', time() + 86400 * 7, '/');
        setcookie('student_id', $student['id'], time() + 86400 * 7, '/');
        setcookie('student_name', urlencode($student['fname'] . ' ' . $student['lname']), time() + 86400 * 7, '/');
        $base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $dest = $base . '/admin.html';
        header('Location: ' . $dest);
        echo '<!DOCTYPE html><html><head><meta http-equiv="refresh" content="0; url=' . htmlspecialchars($dest, ENT_QUOTES) . '"></head><body>Redirecting to student area... <a href="' . htmlspecialchars($dest, ENT_QUOTES) . '">click here</a>.</body></html>';
        exit;
    }

    // Invalid credentials
    $base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    $dest = $base . '/SignIn.htm?error=1';
    header('Location: ' . $dest);
    echo '<!DOCTYPE html><html><head><meta http-equiv="refresh" content="0; url=' . htmlspecialchars($dest, ENT_QUOTES) . '"></head><body>Login failed. <a href="' . htmlspecialchars($dest, ENT_QUOTES) . '">Back to Sign In</a>.</body></html>';
    exit;
}

// If accessed via GET, redirect to sign in
// Fallback redirect
$base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$dest = $base . '/SignIn.htm';
header('Location: ' . $dest);
echo '<!DOCTYPE html><html><head><meta http-equiv="refresh" content="0; url=' . htmlspecialchars($dest, ENT_QUOTES) . '"></head><body>Redirecting... <a href="' . htmlspecialchars($dest, ENT_QUOTES) . '">Sign In</a>.</body></html>';
exit;
?>


