<?php
// ============================================
// TourStack — Auth Controller
// ============================================
require_once __DIR__ . '/../../config/database.php';

class AuthController {

    // ---- LOGIN ----
    public function login(): void {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "All fields are required.";
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }

        $db   = getDB();
        $stmt = $db->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ];
            // Redirect by role
            $redirects = [
                'admin' => BASE_URL . '/index.php?page=admin',
                'host'  => BASE_URL . '/index.php?page=host&action=dashboard',
                'guest' => BASE_URL . '/index.php?page=stays',
            ];
            header('Location: ' . ($redirects[$user['role']] ?? BASE_URL . '/index.php'));
            exit;
        }

        $_SESSION['error'] = "Invalid email or password.";
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }

    // ---- REGISTER ----
    public function register(): void {
        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $role     = trim($_POST['role']     ?? 'guest');

        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = "All fields are required.";
            header('Location: ' . BASE_URL . '/index.php?page=register');
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Invalid email format.";
            header('Location: ' . BASE_URL . '/index.php?page=register');
            exit;
        }
        if (!in_array($role, ['host', 'guest'])) {
            $role = 'guest'; // Admin cannot self-register
        }
        if (strlen($password) < 6) {
            $_SESSION['error'] = "Password must be at least 6 characters.";
            header('Location: ' . BASE_URL . '/index.php?page=register');
            exit;
        }

        $db   = getDB();
        // Check duplicate email
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $_SESSION['error'] = "Email already registered.";
            $stmt->close();
            header('Location: ' . BASE_URL . '/index.php?page=register');
            exit;
        }
        $stmt->close();

        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt   = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $hashed, $role);
        $stmt->execute();
        $stmt->close();

        $_SESSION['success'] = "Registration successful! Please log in.";
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }

    // ---- LOGOUT ----
    public function logout(): void {
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }
}
