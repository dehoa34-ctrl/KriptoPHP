<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$markets = [
    ['name' => 'Bitcoin', 'symbol' => 'BTC', 'price' => '64,231.50', 'change' => '+2.4%', 'up' => true, 'vol' => '$32.4B'],
    ['name' => 'Ethereum', 'symbol' => 'ETH', 'price' => '3,452.12', 'change' => '-1.2%', 'up' => false, 'vol' => '$12.1B'],
    ['name' => 'Solana', 'symbol' => 'SOL', 'price' => '145.67', 'change' => '+5.8%', 'up' => true, 'vol' => '$4.2B'],
    ['name' => 'Cardano', 'symbol' => 'ADA', 'price' => '0.45', 'change' => '+1.1%', 'up' => true, 'vol' => '$0.8B'],
    ['name' => 'Polkadot', 'symbol' => 'DOT', 'price' => '7.23', 'change' => '-0.5%', 'up' => false, 'vol' => '$0.3B'],
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piyasalar | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="padding-left: 320px; padding-top: 20px; padding-right: 20px;">
    
    <?php include 'sidebar.php'; ?>

    <div class="animate-fade">
        <h2 style="margin-bottom: 30px;">Piyasa Takibi</h2>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div class="glass" style="padding: 30px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                            <th style="padding: 15px 0; color: var(--text-muted);">Varlık</th>
                            <th style="padding: 15px 0; color: var(--text-muted);">Fiyat</th>
                            <th style="padding: 15px 0; color: var(--text-muted);">Değişim</th>
                            <th style="padding: 15px 0; color: var(--text-muted);">Hacim</th>
                            <th style="padding: 15px 0; color: var(--text-muted); text-align: right;">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($markets as $m): ?>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 20px 0;">
                                <div style="font-weight: 600;"><?php echo $m['name']; ?></div>
                                <div style="font-size: 12px; color: var(--text-muted);"><?php echo $m['symbol']; ?></div>
                            </td>
                            <td style="padding: 20px 0; font-weight: 500;">$<?php echo $m['price']; ?></td>
                            <td style="padding: 20px 0; color: <?php echo $m['up'] ? 'var(--success)' : 'var(--danger)'; ?>;"><?php echo $m['change']; ?></td>
                            <td style="padding: 20px 0; color: var(--text-muted); font-size: 14px;"><?php echo $m['vol']; ?></td>
                            <td style="padding: 20px 0; text-align: right;">
                                <button class="btn-premium" style="padding: 8px 20px; font-size: 12px;">Al/Sat</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="glass" style="padding: 30px;">
                <h3 style="margin-bottom: 20px; font-size: 18px;">BTC/USDT Grafik</h3>
                <canvas id="marketChart" style="max-height: 250px;"></canvas>
                <div style="margin-top: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span style="color: var(--text-muted);">En Yüksek (24s)</span>
                        <span>$65,120.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span style="color: var(--text-muted);">En Düşük (24s)</span>
                        <span>$63,800.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('marketChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['10:00', '11:00', '12:00', '13:00', '14:00', '15:00'],
                datasets: [{
                    label: 'BTC Price',
                    data: [63800, 64100, 64050, 64500, 64200, 64231],
                    borderColor: '#00f2ff',
                    tension: 0.4,
                    fill: true,
                    backgroundColor: 'rgba(0, 242, 255, 0.1)'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { display: false },
                    y: { display: false }
                }
            }
        });
    </script>
</body>
</html>
