<?php
require_once 'includes/config.php';
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    if ($password !== $confirm_password) {
        $error = 'Şifreler eşleşmiyor.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Kullanıcı adı veya e-posta zaten kullanımda.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, full_name, password, status) VALUES (?, ?, ?, ?, 'pending')");
            if ($stmt->execute([$username, $email, $full_name, $hashed_password])) {
                $message = 'Başarıyla kayıt oldunuz. Yönetici onayından sonra giriş yapabilirsiniz.';
            } else {
                $error = 'Bir hata oluştu.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body style="background: #f4f7f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 40px 20px;">

    <div class="p-card" style="width: 100%; max-width: 480px; padding: 48px;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 32px; font-weight: 800; color: var(--primary); letter-spacing: -1px; margin-bottom: 8px;">CryptoX</h1>
            <p style="color: var(--text-muted); font-size: 14px; font-weight: 500;">Yatırıma Başlamak İçin Hesap Oluşturun</p>
        </div>

        <?php if ($error): ?>
            <div style="background: #fff5f5; border: 1px solid #ff000022; color: var(--danger); padding: 12px; border-radius: 8px; margin-bottom: 24px; font-size: 13px; text-align: center; font-weight: 600;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div style="background: #f0fff4; border: 1px solid #00ff0022; color: var(--success); padding: 20px; border-radius: 12px; margin-bottom: 24px; text-align: center;">
                <p style="font-weight: 600; font-size: 14px;"><?php echo $message; ?></p>
                <a href="index.php" class="btn-buy" style="display: inline-block; margin-top: 16px; text-decoration: none;">Giriş Sayfasına Dön</a>
            </div>
        <?php else: ?>
            <form method="POST">
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Ad Soyad</label>
                    <input type="text" name="full_name" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; outline: none;" required>
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Kullanıcı Adı</label>
                    <input type="text" name="username" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; outline: none;" required>
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">E-posta</label>
                    <input type="email" name="email" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; outline: none;" required>
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Şifre</label>
                    <input type="password" name="password" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; outline: none;" required>
                </div>
                <div style="margin-bottom: 32px;">
                    <label style="display: block; margin-bottom: 6px; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Şifre Tekrar</label>
                    <input type="password" name="confirm_password" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; outline: none;" required>
                </div>

                <button type="submit" class="btn-buy" style="width: 100%; padding: 14px; font-size: 16px; border-radius: 8px;">Kayıt Ol</button>
            </form>
        <?php endif; ?>

        <div style="margin-top: 32px; text-align: center; border-top: 1px solid var(--border); padding-top: 24px;">
            <p style="font-size: 14px; color: var(--text-muted);">Zaten hesabınız var mı?</p>
            <a href="index.php" style="color: var(--primary); text-decoration: none; font-weight: 700; font-size: 14px; display: inline-block; margin-top: 8px;">Giriş Yap</a>
        </div>
    </div>

</body>
</html>
