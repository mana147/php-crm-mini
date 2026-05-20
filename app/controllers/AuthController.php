<?php

class AuthController {
    public static function login(): void {
        if (is_logged_in()) {
            redirect(url('dashboard'));
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
            } else {
                $user = UserModel::findByUsername($username);
                if ($user && password_verify($password, $user['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    redirect(url('dashboard'));
                } else {
                    $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
                }
            }
        }

        require APP_PATH . '/views/auth/login.php';
    }

    public static function logout(): void {
        $_SESSION = [];
        session_destroy();
        redirect('/public/index.php?page=login');
    }
}
