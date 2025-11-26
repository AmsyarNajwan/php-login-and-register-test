<?php
session_start();
require 'config.php'; // Include the database connection file

$login_error = '';

// --- LOGIN LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $login_error = 'Both email and password are required.';
    } else {
        // 1. Fetch user by email
        $stmt = $pdo->prepare("SELECT id, email, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // 2. Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Login successful
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];

                // Redirect to prevent form resubmission
                header('Location: index.php');
                exit;
            } else {
                $login_error = 'Invalid email or password.';
            }
        } else {
            $login_error = 'Invalid email or password.';
        }
    }
}

// --- LOGOUT LOGIC ---
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

// Check status for HTML display
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PHP Secure Login Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }

        h2 {
            color: #333;
        }

        .status-box {
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 1.2em;
        }

        /* Active Status */
        .active {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        /* Guest Status */
        .guest {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Form Styles */
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            opacity: 0.9;
        }

        .error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php if ($is_logged_in): ?>
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?>!</h2>
            <div class="status-box active">
                Current Status: Active User (Logged In)
            </div>
            <p>This content is only visible to logged-in users.</p>
            <a href="index.php?action=logout">
                <button style="background-color: #dc3545;">Logout</button>
            </a>

        <?php else: ?>
            <h2>Login</h2>
            <div class="status-box guest">
                Current Status: Guest User (Not Signed In)
            </div>

            <?php if ($login_error): ?>
                <div class="error"><?php echo $login_error; ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php">
                <label for="email"><b>Email:</b></label>
                <input type="email" placeholder="Enter Email" name="email" required>

                <label for="password"><b>Password:</b></label>
                <input type="password" placeholder="Enter Password" name="password" required>

                <button type="submit" name="login">Log In</button>
            </form>

            <p>Don't have an account? <a href="register.php">Register here</a>.</p>

        <?php endif; ?>
    </div>
</body>

</html>