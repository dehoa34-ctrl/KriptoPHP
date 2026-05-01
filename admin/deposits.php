<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Handle Actions
if (isset($_GET['action'])) {
    $did = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM deposits WHERE id = ?");
    $stmt->execute([$did]);
    $deposit = $stmt->fetch();

    if ($deposit && $deposit['status'] == 'pending') {
        if ($_GET['action'] == 'approve') {
            // Update Deposit Status
            $pdo->prepare("UPDATE deposits SET status = 'approved' WHERE id = ?")->execute([$did]);
            // Update User Balance
            $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$deposit['amount'], $deposit['user_id']]);
        } elseif ($_GET['action'] == 'reject') {
            $pdo->prepare("UPDATE deposits SET status = 'rejected' WHERE id = ?")->execute([$did]);
        }
    }
    header('Location: deposits.php');
    exit;
}

$deposits = $pdo->query("SELECT d.*, u.username, u.full_name FROM deposits d JOIN users u ON d.user_id = u.id ORDER BY d.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yatırma Talepleri | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body style="padding-left: 320px; padding-top: 20px; padding-right: 20px;">
    
    <?php include 'sidebar.php'; ?>

    <div class="animate-fade">
        <h2 style="margin-bottom: 30px;">Yatırma Talepleri</h2>

        <div class="glass" style="padding: 30px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                        <th style="padding: 15px 0; color: var(--text-muted);">Müşteri</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Tutar</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Yöntem</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Tarih</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Durum</th>
                        <th style="padding: 15px 0; color: var(--text-muted); text-align: right;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($deposits as $d): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 15px 0;">
                            <div style="font-weight: 600;"><?php echo $d['full_name']; ?></div>
                            <div style="font-size: 12px; color: var(--text-muted);">@<?php echo $d['username']; ?></div>
                        </td>
                        <td style="padding: 15px 0; font-weight: 600; color: var(--success);">$<?php echo number_format($d['amount'], 2); ?></td>
                        <td style="padding: 15px 0;"><?php echo strtoupper(str_replace('_', ' ', $d['method'])); ?></td>
                        <td style="padding: 15px 0; font-size: 14px; color: var(--text-muted);"><?php echo $d['created_at']; ?></td>
                        <td style="padding: 15px 0;">
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 12px; background: <?php 
                                echo $d['status'] == 'pending' ? 'rgba(255, 184, 0, 0.1)' : ($d['status'] == 'approved' ? 'rgba(0, 255, 163, 0.1)' : 'rgba(255, 77, 77, 0.1)');
                            ?>; color: <?php 
                                echo $d['status'] == 'pending' ? 'var(--warning)' : ($d['status'] == 'approved' ? 'var(--success)' : 'var(--danger)');
                            ?>;">
                                <?php echo ucfirst($d['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 15px 0; text-align: right;">
                            <?php if($d['status'] == 'pending'): ?>
                                <a href="?action=approve&id=<?php echo $d['id']; ?>" class="btn-premium" style="padding: 5px 12px; font-size: 12px; text-decoration: none; margin-right: 5px;">Onayla</a>
                                <a href="?action=reject&id=<?php echo $d['id']; ?>" style="color: var(--danger); text-decoration: none; font-size: 13px; font-weight: 600;">Reddet</a>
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
