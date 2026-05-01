<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Stats
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$pending_users = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn();
$pending_deposits = $pdo->query("SELECT COUNT(*) FROM deposits WHERE status = 'pending'")->fetchColumn();
$pending_withdrawals = $pdo->query("SELECT COUNT(*) FROM withdrawals WHERE status = 'pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body style="padding-left: 320px; padding-top: 20px; padding-right: 20px;">
    
    <?php include 'sidebar.php'; ?>

    <div class="animate-fade">
        <h2 style="margin-bottom: 30px;">Yönetim Paneli Özeti</h2>

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px;">
            <div class="card-stat glass">
                <p style="color: var(--text-muted); margin-bottom: 10px;">Toplam Müşteri</p>
                <h4 style="font-size: 28px;"><?php echo $total_users; ?></h4>
            </div>
            <div class="card-stat glass" style="border-color: var(--warning);">
                <p style="color: var(--text-muted); margin-bottom: 10px;">Onay Bekleyen Kayıt</p>
                <h4 style="font-size: 28px; color: var(--warning);"><?php echo $pending_users; ?></h4>
            </div>
            <div class="card-stat glass" style="border-color: var(--primary);">
                <p style="color: var(--text-muted); margin-bottom: 10px;">Bekleyen Yatırmalar</p>
                <h4 style="font-size: 28px; color: var(--primary);"><?php echo $pending_deposits; ?></h4>
            </div>
            <div class="card-stat glass" style="border-color: var(--danger);">
                <p style="color: var(--text-muted); margin-bottom: 10px;">Bekleyen Çekimler</p>
                <h4 style="font-size: 28px; color: var(--danger);"><?php echo $pending_withdrawals; ?></h4>
            </div>
        </div>

        <div class="glass" style="padding: 30px;">
            <h3 style="margin-bottom: 20px; font-size: 18px;">Son Müşteri Hareketleri</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                        <th style="padding: 15px 0; color: var(--text-muted);">Müşteri</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">İşlem</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Tutar</th>
                        <th style="padding: 15px 0; color: var(--text-muted);">Tarih</th>
                        <th style="padding: 15px 0; color: var(--text-muted); text-align: right;">Durum</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Merge deposits and withdrawals for activity log
                    $activities = $pdo->query("
                        (SELECT u.username, 'Yatırma' as type, d.amount, d.created_at, d.status FROM deposits d JOIN users u ON d.user_id = u.id)
                        UNION
                        (SELECT u.username, 'Çekme' as type, w.amount, w.created_at, w.status FROM withdrawals w JOIN users u ON w.user_id = u.id)
                        ORDER BY created_at DESC LIMIT 10
                    ")->fetchAll();

                    foreach($activities as $a):
                    ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 15px 0; font-weight: 600;"><?php echo $a['username']; ?></td>
                        <td style="padding: 15px 0;"><?php echo $a['type']; ?></td>
                        <td style="padding: 15px 0;">$<?php echo number_format($a['amount'], 2); ?></td>
                        <td style="padding: 15px 0; color: var(--text-muted); font-size: 14px;"><?php echo $a['created_at']; ?></td>
                        <td style="padding: 15px 0; text-align: right;">
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 12px; background: <?php 
                                echo $a['status'] == 'pending' ? 'rgba(255, 184, 0, 0.1)' : ($a['status'] == 'approved' ? 'rgba(0, 255, 163, 0.1)' : 'rgba(255, 77, 77, 0.1)');
                            ?>; color: <?php 
                                echo $a['status'] == 'pending' ? 'var(--warning)' : ($a['status'] == 'approved' ? 'var(--success)' : 'var(--danger)');
                            ?>;">
                                <?php echo ucfirst($a['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
