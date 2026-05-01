<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Handle Actions
if (isset($_GET['action'])) {
    $wid = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM withdrawals WHERE id = ?");
    $stmt->execute([$wid]);
    $withdrawal = $stmt->fetch();

    if ($withdrawal && $withdrawal['status'] == 'pending') {
        if ($_GET['action'] == 'approve') {
            $pdo->prepare("UPDATE withdrawals SET status = 'approved' WHERE id = ?")->execute([$wid]);
        } elseif ($_GET['action'] == 'reject') {
            $pdo->prepare("UPDATE withdrawals SET status = 'rejected' WHERE id = ?")->execute([$wid]);
            // Refund balance
            $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$withdrawal['amount'], $withdrawal['user_id']]);
        }
    }
    header('Location: withdrawals.php');
    exit;
}

$withdrawals = $pdo->query("SELECT w.*, u.username, u.full_name FROM withdrawals w JOIN users u ON w.user_id = u.id ORDER BY w.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Çekme Talepleri | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body style="padding-left: 320px; padding-top: 20px; padding-right: 20px;">
    
    <?php include 'sidebar.php'; ?>

    <div class="animate-fade">
        <h2 style="margin-bottom: 30px;">Çekme Talepleri</h2>

        <div class="glass" style="padding: 30px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                        <th style="padding: 15px 0; color: var(--text-muted);">Müşteri</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Tutar</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Yöntem / Detay</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Hedef</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Durum</th>
                        <th style="padding: 15px 0; color: var(--text-muted); text-align: right;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($withdrawals as $w): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 15px 0;">
                            <div style="font-weight: 600;"><?php echo $w['full_name']; ?></div>
                            <div style="font-size: 12px; color: var(--text-muted);">@<?php echo $w['username']; ?></div>
                        </td>
                        <td style="padding: 15px 0; font-weight: 600; color: var(--danger);">$<?php echo number_format($w['amount'], 2); ?></td>
                        <td style="padding: 15px 0;">
                            <div style="font-weight: 500;"><?php echo strtoupper($w['method']); ?></div>
                            <?php if($w['card_type']): ?>
                                <div style="font-size: 11px; background: var(--primary-glow); color: var(--primary); display: inline-block; padding: 2px 6px; border-radius: 4px; margin-top: 4px;">
                                    <?php echo $w['card_type']; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px 0;">
                            <div style="font-size: 12px; font-family: monospace; max-width: 150px; overflow: hidden; text-overflow: ellipsis;"><?php echo $w['target_address']; ?></div>
                            <div style="font-size: 11px; color: var(--text-muted);"><?php echo $w['card_holder_name']; ?></div>
                        </td>
                        <td style="padding: 15px 0;">
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 12px; background: <?php 
                                echo $w['status'] == 'pending' ? 'rgba(255, 184, 0, 0.1)' : ($w['status'] == 'approved' ? 'rgba(0, 255, 163, 0.1)' : 'rgba(255, 77, 77, 0.1)');
                            ?>; color: <?php 
                                echo $w['status'] == 'pending' ? 'var(--warning)' : ($w['status'] == 'approved' ? 'var(--success)' : 'var(--danger)');
                            ?>;">
                                <?php echo ucfirst($w['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 15px 0; text-align: right;">
                            <?php if($w['status'] == 'pending'): ?>
                                <a href="?action=approve&id=<?php echo $w['id']; ?>" class="btn-premium" style="padding: 5px 12px; font-size: 12px; text-decoration: none; margin-right: 5px;">Onayla</a>
                                <a href="?action=reject&id=<?php echo $w['id']; ?>" style="color: var(--danger); text-decoration: none; font-size: 13px; font-weight: 600;">Reddet</a>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 12px;">İşlem Tamamlandı</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
