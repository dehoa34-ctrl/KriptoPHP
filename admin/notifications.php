<?php
require_once '../includes/config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header('Location: ../index.php'); exit; }

// AUTO-MIGRATION: Create notifications table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('system', 'admin', 'new_coin') DEFAULT 'system',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $type = $_POST['type'];
    
    $stmt = $pdo->prepare("INSERT INTO notifications (title, message, type) VALUES (?, ?, ?)");
    if ($stmt->execute([$title, $content, $type])) {
        $message = "Bildirim başarıyla yayına alındı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Bildirim Gönder | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <main class="main-container">
        <div class="p-card" style="max-width: 800px; margin: 0 auto; padding: 48px; border-radius: 20px;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 30px;">
                <div style="width: 48px; height: 48px; background: var(--primary-soft); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">📢</div>
                <h2 style="font-size: 24px; font-weight: 800;">Duyuru & Bildirim Gönder</h2>
            </div>
            
            <?php if ($message): ?>
                <div style="background: var(--primary-soft); border: 1px solid var(--primary); color: var(--primary); padding: 15px; border-radius: 10px; margin-bottom: 30px; font-weight: 600; text-align: center;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 10px; font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Bildirim Başlığı</label>
                    <input type="text" name="title" class="input-premium" style="height: 54px; font-weight: 600;" placeholder="Örn: Yeni Liste Duyurusu" required>
                </div>
                
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 10px; font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Mesaj İçeriği</label>
                    <textarea name="content" class="input-premium" style="height: 180px; padding: 20px; font-size: 15px;" placeholder="Kullanıcıların göreceği mesajı buraya yazın..." required></textarea>
                </div>

                <div style="margin-bottom: 35px;">
                    <label style="display: block; margin-bottom: 10px; font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Kategori</label>
                    <select name="type" class="input-premium" style="height: 54px; font-weight: 600;" required>
                        <option value="system">Sistem / Bakım Duyurusu</option>
                        <option value="new_coin">Yeni Coin Listeleme</option>
                        <option value="admin">Yönetici Mesajı</option>
                    </select>
                </div>

                <button type="submit" class="btn-buy" style="width: 100%; padding: 20px; font-size: 16px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 97, 255, 0.2);">Yayınla ve Bildirim Gönder</button>
            </form>
        </div>
    </main>
</body>
</html>
