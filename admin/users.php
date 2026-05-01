<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Handle Actions
if (isset($_GET['action'])) {
    $uid = $_GET['id'];
    if ($_GET['action'] == 'approve') {
        $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$uid]);
    } elseif ($_GET['action'] == 'suspend') {
        $pdo->prepare("UPDATE users SET status = 'suspended' WHERE id = ?")->execute([$uid]);
    } elseif ($_GET['action'] == 'delete') {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$uid]);
    }
    header('Location: users.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_pl'])) {
    $uid = $_POST['user_id'];
    $pl = $_POST['pl_ratio'];
    $pdo->prepare("UPDATE users SET profit_loss_ratio = ? WHERE id = ?")->execute([$pl, $uid]);
}

$users = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Müşteri Yönetimi | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body style="padding-left: 320px; padding-top: 20px; padding-right: 20px;">
    
    <?php include 'sidebar.php'; ?>

    <div class="animate-fade">
        <h2 style="margin-bottom: 30px;">Müşteri Yönetimi</h2>

        <div class="glass" style="padding: 30px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                        <th style="padding: 15px 0; color: var(--text-muted);">Müşteri Bilgisi</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Bakiye</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">K/Z Oranı (%)</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Durum</th>
                        <th style="padding: 15px 0; color: var(--text-muted); text-align: right;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 15px 0;">
                            <div style="font-weight: 600;"><?php echo $u['full_name']; ?></div>
                            <div style="font-size: 12px; color: var(--text-muted);">@<?php echo $u['username']; ?> | <?php echo $u['email']; ?></div>
                        </td>
                        <td style="padding: 15px 0; font-weight: 600;">$<?php echo number_format($u['balance'], 2); ?></td>
                        <td style="padding: 15px 0;">
                            <form method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                <input type="number" name="pl_ratio" value="<?php echo $u['profit_loss_ratio']; ?>" step="0.1" class="input-premium" style="padding: 5px; width: 70px;">
                                <button type="submit" name="update_pl" class="btn-premium" style="padding: 5px 10px; font-size: 10px;">Kaydet</button>
                            </form>
                        </td>
                        <td style="padding: 15px 0;">
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 12px; background: <?php 
                                echo $u['status'] == 'pending' ? 'rgba(255, 184, 0, 0.1)' : ($u['status'] == 'active' ? 'rgba(0, 255, 163, 0.1)' : 'rgba(255, 77, 77, 0.1)');
                            ?>; color: <?php 
                                echo $u['status'] == 'pending' ? 'var(--warning)' : ($u['status'] == 'active' ? 'var(--success)' : 'var(--danger)');
                            ?>;">
                                <?php echo ucfirst($u['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 15px 0; text-align: right;">
                            <?php if($u['status'] == 'pending'): ?>
                                <a href="?action=approve&id=<?php echo $u['id']; ?>" style="color: var(--success); text-decoration: none; font-size: 13px; font-weight: 600; margin-right: 10px;">Onayla</a>
                            <?php endif; ?>
                            <?php if($u['status'] != 'suspended'): ?>
                                <a href="?action=suspend&id=<?php echo $u['id']; ?>" style="color: var(--warning); text-decoration: none; font-size: 13px; font-weight: 600; margin-right: 10px;">Askıya Al</a>
                            <?php endif; ?>
                            <a href="?action=delete&id=<?php echo $u['id']; ?>" onclick="return confirm('Emin misiniz?')" style="color: var(--danger); text-decoration: none; font-size: 13px; font-weight: 600;">Sil</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
