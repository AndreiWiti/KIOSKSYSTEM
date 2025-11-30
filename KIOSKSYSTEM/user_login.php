<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$error = '';
$success = '';
$mode = $_GET['mode'] ?? 'login'; // 'login' or 'register'

// Ensure students table exists
try {
    $pdo = get_pdo();
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS `students` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `student_id` VARCHAR(64) NOT NULL UNIQUE,
            `name` VARCHAR(255) NOT NULL,
            `department` VARCHAR(255) NOT NULL,
            `email` VARCHAR(255) DEFAULT NULL,
            `password_hash` VARCHAR(255) DEFAULT NULL,
            `facebook_id` VARCHAR(255) DEFAULT NULL,
            `login_type` ENUM("student","email","facebook") NOT NULL DEFAULT "student",
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_student_id` (`student_id`),
            UNIQUE KEY `idx_email` (`email`),
            INDEX `idx_login_type` (`login_type`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ');
} catch (PDOException $e) {
    // Table might already exist, continue
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';
    
    if ($action === 'register') {
        // Registration - can use either Student ID or Email
        $student_id = trim($_POST['student_id'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Determine registration type
        $use_student_id = !empty($student_id);
        $use_email = !empty($email);
        
        if (!$use_student_id && !$use_email) {
            $error = 'Please provide either Student ID or Email address.';
        } elseif ($name === '') {
            $error = 'Please enter your full name.';
        } elseif ($use_student_id && $department === '') {
            $error = 'Please enter your department.';
        } elseif ($use_email && ($password === '' || strlen($password) < 6)) {
            $error = 'Password must be at least 6 characters for email registration.';
        } elseif ($use_email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            try {
                $pdo = get_pdo();
                
                if ($use_student_id) {
                    // Check if student ID already exists
                    $stmt = $pdo->prepare('SELECT id FROM students WHERE student_id = ? LIMIT 1');
                    $stmt->execute([$student_id]);
                    if ($stmt->fetch()) {
                        $error = 'Student ID already registered. Please login instead.';
                    } else {
                        $stmt = $pdo->prepare('INSERT INTO students (student_id, name, department, login_type) VALUES (?, ?, ?, "student")');
                        $stmt->execute([$student_id, $name, $department]);
                        $success = 'Registration successful! You can now login.';
                        $mode = 'login';
                    }
                } else {
                    // Email registration
                    $stmt = $pdo->prepare('SELECT id FROM students WHERE email = ? LIMIT 1');
                    $stmt->execute([$email]);
                    if ($stmt->fetch()) {
                        $error = 'Email already registered. Please login instead.';
                    } else {
                        $password_hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare('INSERT INTO students (email, password_hash, name, login_type) VALUES (?, ?, ?, "email")');
                        $stmt->execute([$email, $password_hash, $name]);
                        $success = 'Registration successful! You can now login.';
                        $mode = 'login';
                    }
                }
            } catch (PDOException $e) {
                $error = 'Registration failed: ' . $e->getMessage();
            }
        }
    } else {
        // Login - can use either Student ID or Email
        $student_id = trim($_POST['student_id'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Determine login type
        $use_student_id = !empty($student_id);
        $use_email = !empty($email);
        
        if (!$use_student_id && !$use_email) {
            $error = 'Please provide either Student ID or Email address.';
        } elseif ($use_student_id) {
            // Student ID login
            if ($name === '' || $department === '') {
                $error = 'Please fill in all fields for student login.';
            } else {
                try {
                    $pdo = get_pdo();
                    $stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ? AND name = ? AND department = ? LIMIT 1');
                    $stmt->execute([$student_id, $name, $department]);
                    $student = $stmt->fetch();
                    if ($student) {
                        $_SESSION['student'] = [
                            'id' => (int)$student['id'],
                            'student_id' => $student['student_id'],
                            'name' => $student['name'],
                            'department' => $student['department'],
                            'login_type' => 'student'
                        ];
                        header('Location: home.php');
                        exit;
                    } else {
                        $error = 'Invalid credentials. Please check your information or register.';
                    }
                } catch (PDOException $e) {
                    $error = 'Login failed: ' . $e->getMessage();
                }
            }
        } else {
            // Email login
            if ($password === '') {
                $error = 'Please enter your password.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } else {
                try {
                    $pdo = get_pdo();
                    $stmt = $pdo->prepare('SELECT * FROM students WHERE email = ? LIMIT 1');
                    $stmt->execute([$email]);
                    $student = $stmt->fetch();
                    if ($student && password_verify($password, (string)$student['password_hash'])) {
                        $_SESSION['student'] = [
                            'id' => (int)$student['id'],
                            'email' => $student['email'],
                            'name' => $student['name'] ?? '',
                            'login_type' => 'email'
                        ];
                        header('Location: home.php');
                        exit;
                    } else {
                        $error = 'Invalid email or password.';
                    }
                } catch (PDOException $e) {
                    $error = 'Login failed: ' . $e->getMessage();
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $mode === 'register' ? 'Student Registration' : 'Student Login'; ?> - DLSP Registrar Kiosk</title>
    <link rel="icon" type="image/jpeg" href="favicon.php" />
    <link rel="shortcut icon" type="image/jpeg" href="favicon.php" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <style>
        body.kiosk {
            background: url('assets/images/university-entrance.png');
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
        .mode-toggle {
            display: flex;
            gap: 0;
            margin-bottom: 14px;
            border-bottom: 2px solid rgba(10, 60, 46, 0.35);
            font-family:"Playfair Display","Times New Roman",serif;
        }
        .mode-btn {
            flex: 1;
            padding: 10px 0 8px;
            background: #EEE7CA;
            border: none;
            border-bottom: 3px solid transparent;
            color: #0f1f1a;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
        }
        .mode-btn.active {
            border-bottom-color: #0A3C2E;
            color: #0A3C2E;
            background: #d8e4d6;
        }
        .mode-btn:hover {
            background: rgba(13, 176, 122, 0.05);
        }
        .form-section {
            margin-bottom: 14px;
        }
        .form-section-title {
            font-size: 14px;
            font-weight: 600;
            color: #0A3C2E;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid rgba(10, 60, 46, 0.2);
        }
        .form-divider {
            text-align: center;
            margin: 20px 0;
            color: #0f1f1a;
            font-size: 14px;
            position: relative;
        }
        .form-divider::before,
        .form-divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: rgba(10, 60, 46, 0.2);
        }
        .form-divider::before {
            left: 0;
        }
        .form-divider::after {
            right: 0;
        }
        .step-field label{
            display:block;
            text-align:left;
            margin:0 0 4px 4px;
            font-size:12px;
            font-weight:700;
            color:#1f332d;
        }
        #userLoginForm input[type="text"],
        #userLoginForm input[type="email"],
        #userLoginForm input[type="password"] {
            width:100%;
            border-radius:999px;
            border:1px solid #0A3C2E;
            padding:10px 40px 10px 14px;
            font-size:13px;
            background:#cfe3d4;
            color:#0f1f1a;
            box-shadow:0 4px 10px rgba(0,0,0,0.18), inset 0 1px 0 rgba(255,255,255,0.9);
        }
        #userLoginForm input::placeholder {
            color: rgba(15, 31, 26, 0.6);
        }
        .switch-link {
            text-align: center;
            margin-top: 10px;
            color: #0f1f1a;
            font-size: 14px;
        }
        .switch-link a {
            color: #0A3C2E;
            font-weight: 600;
            text-decoration: none;
        }
        .switch-link a:hover {
            text-decoration: underline;
        }
        .social-row{display:flex;align-items:center;gap:8px;}
        .social-footer{margin-top:8px;padding-top:8px;border-top:1px solid rgba(10,60,46,0.3);display:flex;align-items:center;gap:10px;font-size:13px;color:#0f1f1a;}
        .social-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width:34px;height:34px;
            padding:0;
            border-radius:999px;
            border:1px solid transparent;
            background:#ffffff;
            cursor:pointer;
            transition:all .2s ease;
        }
        .social-btn:hover {
            background: rgba(13, 176, 122, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .social-btn.facebook {
            background:#1877F2;
            border-color:#1455b9;
            color:#ffffff;
        }
        .social-btn.facebook:hover {
            background: rgba(59, 89, 152, 0.3);
        }
        .social-btn.email {
            background:#ffffff;
            border-color:#d0d0d0;
        }
        .social-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }
        .social-btn.email .social-icon {
            color: #0f1f1a;
        }
        .social-btn.facebook .social-icon {
            color: #ffffff;
        }
    </style>
</head>
<body class="kiosk">
    <div class="container">
        <header class="ticket-header">
            <img class="school-logo" src="assets/images/441281302_977585947490493_7271137553168216114_n.jpg" alt="DLSP Logo" />
            <div class="title-center">
                <h1>iQueue DLSP</h1>
                <p>Dalubhasaan ng Lungsod ng San Pablo Queuing System</p>
            </div>
        </header>

        <main class="ticket-card" style="max-width:480px;" role="region" aria-labelledby="loginTitle">
            <div class="mode-toggle">
                <a href="?mode=login" class="mode-btn <?php echo $mode === 'login' ? 'active' : ''; ?>">Login</a>
                <a href="?mode=register" class="mode-btn <?php echo $mode === 'register' ? 'active' : ''; ?>">Sign Up</a>
            </div>

            <div id="loginTitle" class="ticket-heading" style="text-align:center; font-weight:700; margin-bottom:8px;">
              <?php echo $mode === 'register' ? 'Create an Account' : 'Student Log In'; ?>
            </div>

            <?php if ($error !== ''): ?>
                <div class="eta-line" style="color:#b91c1c; margin-bottom:12px; padding:10px; background:rgba(185,28,28,0.1); border-radius:8px;">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success !== ''): ?>
                <div class="eta-line" style="color:#059669; margin-bottom:12px; padding:10px; background:rgba(5,150,105,0.1); border-radius:8px;">
                    <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form id="userLoginForm" method="post" style="display:flex; flex-direction:column; gap:12px;">
                <input type="hidden" name="action" value="<?php echo $mode; ?>" />

                <?php if ($mode === 'login'): ?>
                  <div class="form-section" style="margin-bottom:8px;">
                    <div class="step-field">
                      <label for="email">Email Address</label>
                      <input type="email" id="email" name="email" placeholder="Your email address" autocomplete="email" />
                    </div>
                    <div class="step-field">
                      <label for="name">Name</label>
                      <input type="text" id="name" name="name" placeholder="Enter your full name" />
                    </div>
                    <div class="step-field">
                      <label for="password">Password</label>
                      <div style="position:relative;">
                        <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password" />
                        <button type="button" onclick="toggleUserPwd()" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);border:none;background:#0A3C2E;color:#fff;width:30px;height:30px;border-radius:999px;cursor:pointer;display:flex;align-items:center;justify-content:center;">👁️</button>
                      </div>
                    </div>
                  </div>

                  <!-- keep student/department fields hidden so existing logic still works if needed -->
                  <input type="hidden" id="student_id" name="student_id" value="" />
                  <input type="hidden" id="department" name="department" value="" />

                <?php else: ?>

                  <!-- Sign Up card style: email, name, password, confirm password -->
                  <div class="form-section" style="margin-bottom:6px;">
                    <div class="step-field">
                      <label for="email">Email Address</label>
                      <input type="email" id="email" name="email" placeholder="Your email address" autocomplete="email" />
                    </div>
                    <div class="step-field">
                      <label for="name">Name</label>
                      <input type="text" id="name" name="name" placeholder="Enter your full name" required />
                    </div>
                    <div class="step-field">
                      <label for="password">Password</label>
                      <div style="position:relative;">
                        <input type="password" id="password" name="password" placeholder="Password (min 6 characters)" autocomplete="new-password" />
                        <button type="button" onclick="toggleUserPwd()" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);border:none;background:#0A3C2E;color:#fff;width:30px;height:30px;border-radius:999px;cursor:pointer;display:flex;align-items:center;justify-content:center;">👁️</button>
                      </div>
                    </div>
                  </div>

                  <!-- keep student/department fields hidden so existing registration logic can still branch if needed -->
                  <input type="hidden" id="student_id" name="student_id" value="" />
                  <input type="hidden" id="department" name="department" value="" />

                <?php endif; ?>

                <div class="ticket-actions" style="justify-content:center; margin-top:6px;">
                    <button class="btn ticket-btn" type="submit"><?php echo $mode === 'register' ? 'Sign Up' : 'Log In'; ?></button>
                </div>

                <?php if ($mode === 'login'): ?>
                  <div class="switch-link" style="margin-top:6px;">Forgot Password?</div>
                  <div class="social-footer">
                    <div>Or continue with:</div>
                    <div class="social-row">
                      <button type="button" class="social-btn email" onclick="window.open('https://mail.google.com','_blank')">
                        <img src="https://www.google.com/favicon.ico" alt="G" class="social-icon" />
                      </button>
                      <button type="button" class="social-btn facebook" onclick="window.open('https://www.facebook.com/login.php','_blank')">
                        <span class="social-icon" style="font-weight:bold;">f</span>
                      </button>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="social-footer">
                    <div>Or continue with:</div>
                    <div class="social-row">
                      <button type="button" class="social-btn email" onclick="window.open('https://mail.google.com','_blank')">
                        <img src="https://www.google.com/favicon.ico" alt="G" class="social-icon" />
                      </button>
                      <button type="button" class="social-btn facebook" onclick="window.open('https://www.facebook.com/login.php','_blank')">
                        <span class="social-icon" style="font-weight:bold;">f</span>
                      </button>
                    </div>
                  </div>
                <?php endif; ?>
            </form>

            <div class="switch-link">
                <?php if ($mode === 'login'): ?>
                    Don't have an account? <a href="?mode=register">Register here</a>
                <?php else: ?>
                    Already have an account? <a href="?mode=login">Login here</a>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function showEmailForm() {
            const emailForm = document.getElementById('emailForm');
            const emailBtn = document.getElementById('emailBtn');
            const facebookForm = document.getElementById('facebookForm');
            const facebookBtn = document.getElementById('facebookBtn');
            
            // Hide Facebook form if open
            if (facebookForm.style.display === 'block') {
                facebookForm.style.display = 'none';
                facebookBtn.style.marginBottom = '0';
            }
            
            if (emailForm.style.display === 'none') {
                emailForm.style.display = 'block';
                emailBtn.style.marginBottom = '10px';
                // Focus on email input
                setTimeout(() => {
                    document.getElementById('email').focus();
                }, 100);
            } else {
                emailForm.style.display = 'none';
                emailBtn.style.marginBottom = '0';
            }
        }

        function showFacebookForm() {
            const facebookForm = document.getElementById('facebookForm');
            const facebookBtn = document.getElementById('facebookBtn');
            const emailForm = document.getElementById('emailForm');
            const emailBtn = document.getElementById('emailBtn');
            
            // Hide Email form if open
            if (emailForm.style.display === 'block') {
                emailForm.style.display = 'none';
                emailBtn.style.marginBottom = '0';
            }
            
            if (facebookForm.style.display === 'none') {
                facebookForm.style.display = 'block';
                facebookBtn.style.marginBottom = '10px';
                // Focus on Facebook email input
                setTimeout(() => {
                    document.getElementById('facebook_email').focus();
                }, 100);
            } else {
                facebookForm.style.display = 'none';
                facebookBtn.style.marginBottom = '0';
            }
        }

        function handleFacebookLogin() {
            // This function is now replaced by showFacebookForm()
            // But keeping it for backward compatibility
            showFacebookForm();
        }
    </script>
</body>
</html>
