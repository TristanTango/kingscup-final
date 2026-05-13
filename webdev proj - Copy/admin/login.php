<<<<<<< HEAD
<?php
require_once __DIR__ . '/../includes/functions.php';
session_boot();

// Already logged in as admin?
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
   if ($_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard.php");
} else {
    header("Location: customer/index.php");
}
exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Call Laravel API
    $ch = curl_init('http://127.0.0.1:8000/api/login');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode(['email' => $email, 'password' => $password]),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);

    if ($httpCode === 200 && isset($data['id']) && $data['role'] === 'admin') {
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['role']     = $data['role'];
        $_SESSION['username'] = $data['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – King's Cup</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: #3B1F0F; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-wrap { background: #F0EDE8; border-radius: 16px; padding: 40px 36px; width: 100%; max-width: 380px; box-shadow: 0 8px 40px rgba(0,0,0,.35); }
        .brand { text-align: center; margin-bottom: 28px; }
        .brand-logo { width: 56px; height: 56px; background: #C8A96E; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; font-size: 24px; color: #3B1F0F; font-weight: 700; margin: 0 auto 12px; }
        .brand h1 { font-family: 'Playfair Display', serif; font-size: 22px; color: #2A1A0A; }
        .brand p { font-size: 13px; color: #A89282; margin-top: 3px; }
        .alert-error { background: #FEE2E2; color: #991B1B; border-radius: 8px; padding: 10px 14px; font-size: 13px; margin-bottom: 18px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #6B5744; margin-bottom: 6px; }
        input { width: 100%; padding: 10px 14px; border: 1px solid #E2D9CF; border-radius: 8px; font-size: 14px; font-family: 'DM Sans', sans-serif; background: #fff; color: #2A1A0A; outline: none; }
        input:focus { border-color: #C8A96E; }
        .btn-login { width: 100%; padding: 12px; background: #3B1F0F; color: #C8A96E; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; font-family: 'DM Sans', sans-serif; cursor: pointer; margin-top: 8px; transition: background .2s; }
        .btn-login:hover { background: #C8A96E; color: #3B1F0F; }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="brand">
        <div class="brand-logo">K</div>
        <h1>King's Cup</h1>
        <p>Admin Dashboard Login</p>
    </div>

    <?php if ($error): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="btn-login">Sign In</button>
    </form>
</div>
</body>
=======
<?php

require_once __DIR__ . '/../includes/config.php';

if (!isset($conn)) {
    die('Database connection not available.');
}

// Already logged in? Skip login page
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? AND role = 'admin'");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        // Verify hashed password
        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid username or password.";
        }

    } else {
        $error = "Invalid username or password.";
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – King's Cup</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #3B1F0F;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrap {
            background: #F0EDE8;
            border-radius: 16px;
            padding: 40px 36px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 8px 40px rgba(0,0,0,.35);
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 56px; height: 56px;
            background: #C8A96E;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: #3B1F0F;
            font-weight: 700;
            margin: 0 auto 12px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #2A1A0A;
        }

        .brand p {
            font-size: 13px;
            color: #A89282;
            margin-top: 3px;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #6B5744;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #E2D9CF;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            color: #2A1A0A;
            outline: none;
            transition: border-color .2s;
        }

        input:focus {
            border-color: #C8A96E;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #3B1F0F;
            color: #C8A96E;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            margin-top: 8px;
            transition: background .2s;
        }

        .btn-login:hover {
            background: #C8A96E;
            color: #3B1F0F;
        }
    </style>
</head>
<body>

<div class="login-wrap">

    <div class="brand">
        <div class="brand-logo">K</div>
        <h1>King's Cup</h1>
        <p>Admin Dashboard Login</p>
    </div>

    <?php if ($error): ?>
        <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text"
                   id="username"
                   name="username"
                   placeholder="Enter your username"
                   required
                   autocomplete="username">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Enter your password"
                   required
                   autocomplete="current-password">
        </div>

        <button type="submit" name="login" class="btn-login">
            Login
        </button>

    </form>

</div>

</body>
>>>>>>> 95f4f187c8ad2d81ffe20c5012e6523ef6ce9c21
</html>