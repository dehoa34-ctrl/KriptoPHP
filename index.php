<?php
require_once 'includes/config.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: dashboard/index.php');
    }
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] == 'pending') {
                $error = 'Hesabınız onay bekliyor.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header('Location: ' . ($user['role'] == 'admin' ? 'admin/dashboard.php' : 'dashboard/index.php'));
                exit;
            }
        } else {
            $error = 'Hatalı giriş bilgileri.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body style="background: #f4f7f9; display: flex; align-items: center; justify-content: center; height: 100vh; padding: 20px;">

    <div class="p-card" style="width: 100%; max-width: 440px; padding: 48px;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 32px; font-weight: 800; color: var(--primary); letter-spacing: -1px; margin-bottom: 8px;">CryptoX</h1>
            <p style="color: var(--text-muted); font-size: 14px; font-weight: 500;">Premium Yatırım Deneyimine Giriş Yapın</p>
        </div>

        <?php if ($error): ?>
            <div style="background: #fff5f5; border: 1px solid #ff000022; color: var(--danger); padding: 12px; border-radius: 8px; margin-bottom: 24px; font-size: 13px; text-align: center; font-weight: 600;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Kullanıcı Adı</label>
                <input type="text" name="username" style="width: 100%; padding: 14px; border: 1px solid var(--border); border-radius: 10px; font-size: 15px; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'" required>
            </div>
            
            <div style="margin-bottom: 32px;">
                <label style="display: block; margin-bottom: 8px; font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Şifre</label>
                <input type="password" name="password" style="width: 100%; padding: 14px; border: 1px solid var(--border); border-radius: 10px; font-size: 15px; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'" required>
            </div>

            <button type="submit" class="btn-buy" style="width: 100%; padding: 16px; font-size: 16px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 97, 255, 0.2);">Oturum Aç</button>
        </form>

        <div style="margin-top: 32px; text-align: center; border-top: 1px solid var(--border); padding-top: 24px;">
            <p style="font-size: 14px; color: var(--text-muted);">Henüz hesabınız yok mu?</p>
            <a href="register.php" style="color: var(--primary); text-decoration: none; font-weight: 700; font-size: 14px; display: inline-block; margin-top: 8px;">Hemen Kayıt Olun</a>
        </div>
    </div>

</body>
</html>
