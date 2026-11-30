<?php
class AuthController {
    public function index() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance();
            $email = $_POST['email']; $password = $_POST['password'];
            $user = $db->query("SELECT * FROM users WHERE email = ?", [$email])->fetch();
            if ($user && password_verify($password, $user['password_hash'])) {
                if(!$user['is_active']) { $error = "Account banned. Contact admin."; }
                else {
                    $_SESSION['user_id'] = $user['id'];
                    ActivityLog::record($user['id'], 'login', "Logged in from IP");
                    $redirect = $user['is_admin'] ? APP_URL.'/admin' : APP_URL.'/dashboard';
                    header("Location: $redirect"); exit;
                }
            } else { $error = "Invalid credentials"; }
        }
        require __DIR__ . '/../views/auth/login.php';
    }
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance();
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            try {
                $db->query("INSERT INTO users (full_name, business_name, phone, email, password_hash) VALUES (?, ?, ?, ?, ?)", 
                    [$_POST['full_name'], $_POST['business_name'], $_POST['phone'], $_POST['email'], $hash]);
                $newUser = $db->query("SELECT id FROM users WHERE email = ?", [$_POST['email']])->fetch();
                ActivityLog::record($newUser['id'], 'registration', "New agent registered");
                header("Location: " . APP_URL . "/login"); exit;
            } catch (Exception $e) { $error = "Email or phone already exists"; }
        }
        require __DIR__ . '/../views/auth/register.php';
    }
    public function logout() {
        if(isset($_SESSION['user_id'])) ActivityLog::record($_SESSION['user_id'], 'logout', '');
        session_destroy(); header("Location: " . APP_URL . "/login"); exit;
    }
}
