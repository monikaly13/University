<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php'; // provides $pdo (PDO)

// Ensure students table exists and has required columns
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

// Helper to read JSON body
function read_json_body() {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

// Simple auth: for write ops, require admin (PHP session or cookie)
session_start();
function require_admin_for_write() {
    $isAdminSession = isset($_SESSION['admin_username']);
    $isAdminCookie = isset($_COOKIE['role']) && $_COOKIE['role'] === 'admin';
    if (!$isAdminSession && !$isAdminCookie) {
        http_response_code(403);
        echo json_encode(['error' => 'Admin privileges required']);
        exit;
    }
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // If admin, return all students. If student, return only their info.
        $isAdmin = isset($_SESSION['admin_username']) || (isset($_COOKIE['role']) && $_COOKIE['role'] === 'admin');
        $isStudent = isset($_SESSION['student_id']) || (isset($_COOKIE['role']) && $_COOKIE['role'] === 'student');
        if ($isAdmin) {
            $stmt = $pdo->query('SELECT id, fname, lname, gender, address, class, student_rank FROM students ORDER BY id ASC');
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($rows);
            exit;
        } elseif ($isStudent) {
            $studentId = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : (isset($_COOKIE['student_id']) ? $_COOKIE['student_id'] : '');
            $stmt = $pdo->prepare('SELECT id, fname, lname, gender, address, class, student_rank FROM students WHERE id = ? LIMIT 1');
            $stmt->execute([$studentId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($row ? [$row] : []);
            exit;
        } else {
            http_response_code(403);
            echo json_encode(['error' => 'Not authorized']);
            exit;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin_for_write();
        $data = read_json_body();
        $action = isset($data['action']) ? $data['action'] : '';

        if ($action === 'create') {
            $stmt = $pdo->prepare('INSERT INTO students (id, fname, lname, gender, address, class, student_rank) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                trim((string)$data['id']),
                trim((string)$data['fname']),
                trim((string)$data['lname']),
                isset($data['gender']) ? (string)$data['gender'] : null,
                isset($data['address']) ? (string)$data['address'] : null,
                isset($data['class']) ? (string)$data['class'] : null,
                isset($data['student_rank']) ? (string)$data['student_rank'] : null,
            ]);
            echo json_encode(['status' => 'ok']);
            exit;
        }

        if ($action === 'update') {
            $stmt = $pdo->prepare('UPDATE students SET id = ?, fname = ?, lname = ?, gender = ?, address = ?, class = ?, student_rank = ? WHERE id = ?');
            $stmt->execute([
                trim((string)$data['id']),
                trim((string)$data['fname']),
                trim((string)$data['lname']),
                isset($data['gender']) ? (string)$data['gender'] : null,
                isset($data['address']) ? (string)$data['address'] : null,
                isset($data['class']) ? (string)$data['class'] : null,
                isset($data['student_rank']) ? (string)$data['student_rank'] : null,
                trim((string)$data['originalId']),
            ]);
            echo json_encode(['status' => 'ok']);
            exit;
        }

        if ($action === 'delete') {
            $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
            $stmt->execute([trim((string)$data['id'])]);
            echo json_encode(['status' => 'ok']);
            exit;
        }

        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

?>


