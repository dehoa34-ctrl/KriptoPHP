<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$deposits = $pdo->prepare("SELECT amount, method, status, created_at, 'Yatırma' as type FROM deposits WHERE user_id = ? ORDER BY created_at DESC");
$deposits->execute([$user_id]);
$d_list = $deposits->fetchAll();

$withdrawals = $pdo->prepare("SELECT amount, method, status, created_at, 'Çekme' as type FROM withdrawals WHERE user_id = ? ORDER BY created_at DESC");
$withdrawals->execute([$user_id]);
$w_list = $withdrawals->fetchAll();

$all = array_merge($d_list, $w_list);
usort($all, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İşlem Geçmişi | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body style="padding-left: 320px; padding-top: 20px; padding-right: 20px;">
    
    <?php include 'sidebar.php'; ?>

    <div class="animate-fade">
        <h2 style="margin-bottom: 30px;">İşlem Geçmişi</h2>

        <div class="glass" style="padding: 30px;">
            <?php if (empty($all)): ?>
                <div style="text-align: center; padding: 50px;">
                    <p style="color: var(--text-muted);">Henüz bir işleminiz bulunmuyor.</p>
                </div>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                            <th style="padding: 15px 0; color: var(--text-muted);">İşlem Türü</th>
                            <th style="padding: 15px 0; color: var(--text-muted);">Tutar</th>
                            <th style="padding: 15px 0; color: var(--text-muted);">Yöntem</th>
                            <th style="padding: 15px 0; color: var(--text-muted);">Tarih</th>
                            <th style="padding: 15px 0; color: var(--text-muted); text-align: right;">Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($all as $item): ?>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 15px 0; font-weight: 600; color: <?php echo $item['type'] == 'Yatırma' ? 'var(--success)' : 'var(--danger)'; ?>;">
                                <?php echo $item['type']; ?>
                            </td>
                            <td style="padding: 15px 0; font-weight: 500;">$<?php echo number_format($item['amount'], 2); ?></td>
                            <td style="padding: 15px 0;"><?php echo strtoupper(str_replace('_', ' ', $item['method'])); ?></td>
                            <td style="padding: 15px 0; color: var(--text-muted); font-size: 14px;"><?php echo $item['created_at']; ?></td>
                            <td style="padding: 15px 0; text-align: right;">
                                <span style="padding: 4px 10px; border-radius: 20px; font-size: 12px; background: <?php 
                                    echo $item['status'] == 'pending' ? 'rgba(255, 184, 0, 0.1)' : ($item['status'] == 'approved' ? 'rgba(0, 255, 163, 0.1)' : 'rgba(255, 77, 77, 0.1)');
                                ?>; color: <?php 
                                    echo $item['status'] == 'pending' ? 'var(--warning)' : ($item['status'] == 'approved' ? 'var(--success)' : 'var(--danger)');
                                ?>;">
                                    <?php echo ucfirst($item['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
