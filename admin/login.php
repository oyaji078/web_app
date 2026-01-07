<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$debug = ''; // Debug log

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once __DIR__ . '/../config/database.php';
    
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    $debug = "DEBUG: Username='{$username}', Password length=" . strlen($password);
    
    if ($username && $password) {
        $stmt = $pdo->prepare('SELECT id, password FROM admin WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user) {
            $debug .= " | DB Password: '{$user['password']}' | Submitted: '{$password}' | Match: " . ($password === $user['password'] ? 'YES' : 'NO');
            
            if ($password === $user['password']) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['username'] = $username;
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Username atau password salah!';
            }
        } else {
            $debug .= " | User NOT FOUND in database";
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Isi semua field!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SDN 5 Mamben Daya</title>
    <link rel="stylesheet" href="../assets/lib/fontawesome/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #143D60 0%, #0f2d47 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #143D60 0%, #1a5380 100%);
            color: #fff;
            padding: 40px 30px;
            text-align: center;
        }

        .login-logo {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #DDEB9D;
        }

        .login-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-header p {
            font-size: 0.95rem;
            color: #b0d4e8;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #143D60;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: #143D60;
            box-shadow: 0 0 0 0.2rem rgba(20, 61, 96, 0.1);
        }

        .form-group input::placeholder {
            color: #adb5bd;
        }

        .form-group-input-icon {
            position: relative;
        }

        .form-group-input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1rem;
            pointer-events: none;
        }

        .form-group-input-icon input {
            padding-left: 45px;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #EB5B00 0%, #d94300 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(235, 91, 0, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert-login {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-danger-login {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }

        .login-footer {
            text-align: center;
            padding: 20px 30px;
            background-color: #f8f9fa;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .login-info {
            background-color: #f0f4ff;
            border-left: 4px solid #143D60;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #143D60;
        }

        .login-info strong {
            display: block;
            margin-bottom: 8px;
        }

        .form-group-password {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            background: none;
            border: none;
            font-size: 1rem;
        }

        @media (max-width: 480px) {
            .login-header {
                padding: 30px 20px;
            }

            .login-header h1 {
                font-size: 1.5rem;
            }

            .login-body {
                padding: 30px 20px;
            }

            .login-logo {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-school"></i>
                </div>
                <h1>Admin Panel</h1>
                <p>SDN 5 Mamben Daya</p>
            </div>

            <div class="login-body">
                <?php if ($error): ?>
                    <div class="alert-login alert-danger-login">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($debug && ($_GET['debug'] ?? false)): ?>
                    <div style="background-color: #fff3cd; border: 1px solid #ffc107; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 0.85rem; color: #856404; word-break: break-all;">
                        <strong>DEBUG INFO:</strong><br><?php echo htmlspecialchars($debug); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="form-group-input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="form-group-input-icon form-group-password">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>Login
                    </button>
                </form>

                <div class="login-info">
                    <strong><i class="fas fa-info-circle" style="margin-right: 8px;"></i>Demo Credentials</strong>
                    Username: <strong>admin</strong><br>
                    Password: <strong>admin</strong>
                </div>
            </div>

            <div class="login-footer">
                <i class="fas fa-shield-alt" style="margin-right: 5px;"></i>Akses Admin Terbatas - 2026
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.toggle-password i');
            
            if (!passwordInput || !toggleBtn) {
                console.error('Toggle password elements not found');
                return;
            }
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.classList.remove('fa-eye');
                toggleBtn.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleBtn.classList.remove('fa-eye-slash');
                toggleBtn.classList.add('fa-eye');
            }
        }

        // Initialize on page load untuk memastikan elements sudah loaded
        document.addEventListener('DOMContentLoaded', function() {
            const togglePasswordBtn = document.querySelector('.toggle-password');
            const passwordInput = document.getElementById('password');
            
            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    togglePassword();
                });
            }
        });
    </script>
</body>
</html>
