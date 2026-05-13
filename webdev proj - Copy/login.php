<?php
require_once __DIR__ . '/includes/functions.php';
session_boot();

// Already logged in?
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        redirect(APP_URL . '/admin/dashboard.php');
    } else {
        redirect(APP_URL . '/customer/index.php');
    }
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

    if ($httpCode === 200 && isset($data['id'])) {
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['role']     = $data['role'];
        $_SESSION['username'] = $data['username'];

        if ($data['role'] === 'admin') {
            redirect(APP_URL . '/admin/dashboard.php');
        } else {
            redirect(APP_URL . '/customer/index.php');
        }
    } else {
        $error = $data['message'] ?? 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — King's Cup</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/css/style.css">
</head>
<body>
<div class="auth-page" style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:#3B1F0F;padding:24px;">
    <div style="background:#F0EDE8;border-radius:16px;padding:40px 36px;width:100%;max-width:420px;box-shadow:0 8px 40px rgba(0,0,0,.35);">
        
        <div style="text-align:center;margin-bottom:28px;">
            <div style="width:56px;height:56px;background:#C8A96E;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:24px;color:#3B1F0F;font-weight:700;margin:0 auto 12px;">K</div>
            <h1 style="font-family:'Playfair Display',serif;font-size:22px;color:#2A1A0A;">Welcome Back</h1>
            <p style="font-size:13px;color:#A89282;margin-top:4px;">Sign in to King's Cup</p>
        </div>

        <?php if ($error): ?>
            <div style="background:#FEE2E2;color:#991B1B;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:18px;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;font-weight:500;color:#6B5744;margin-bottom:6px;">Email</label>
                <input type="email" name="email" required
                       style="width:100%;padding:10px 14px;border:1px solid #E2D9CF;border-radius:8px;font-size:14px;font-family:'DM Sans',sans-serif;background:#fff;color:#2A1A0A;outline:none;"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;font-weight:500;color:#6B5744;margin-bottom:6px;">Password</label>
                <input type="password" name="password" required
                       style="width:100%;padding:10px 14px;border:1px solid #E2D9CF;border-radius:8px;font-size:14px;font-family:'DM Sans',sans-serif;background:#fff;color:#2A1A0A;outline:none;">
            </div>

            <button type="submit"
                    style="width:100%;padding:12px;background:#3B1F0F;color:#C8A96E;border:none;border-radius:8px;font-size:15px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;margin-top:8px;">
                Sign In
            </button>
        </form>

        <p style="text-align:center;font-size:13px;color:#A89282;margin-top:20px;">
            Don't have an account? 
            <a href="<?= APP_URL ?>/customer/register.php" style="color:#C8A96E;font-weight:600;">Create one here</a>
        </p>
    </div>
</div>
</body>
</html>