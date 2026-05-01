<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$markets = [
    ['name' => 'Bitcoin', 'symbol' => 'BTC', 'price' => 64231.50, 'change' => '+2.4%', 'up' => true],
    ['name' => 'Ethereum', 'symbol' => 'ETH', 'price' => 3452.12, 'change' => '-1.2%', 'up' => false],
    ['name' => 'Binance Coin', 'symbol' => 'BNB', 'price' => 589.45, 'change' => '+0.8%', 'up' => true],
    ['name' => 'Solana', 'symbol' => 'SOL', 'price' => 145.67, 'change' => '+5.8%', 'up' => true],
    ['name' => 'Ripple', 'symbol' => 'XRP', 'price' => 0.61, 'change' => '-0.4%', 'up' => false],
    ['name' => 'Cardano', 'symbol' => 'ADA', 'price' => 0.45, 'change' => '+1.1%', 'up' => true],
    ['name' => 'Dogecoin', 'symbol' => 'DOGE', 'price' => 0.16, 'change' => '+12.4%', 'up' => true],
    ['name' => 'Polkadot', 'symbol' => 'DOT', 'price' => 7.23, 'change' => '-0.5%', 'up' => false],
    ['name' => 'Chainlink', 'symbol' => 'LINK', 'price' => 18.23, 'change' => '+2.1%', 'up' => true],
    ['name' => 'Avalanche', 'symbol' => 'AVAX', 'price' => 38.45, 'change' => '-1.8%', 'up' => false],
    ['name' => 'Tron', 'symbol' => 'TRX', 'price' => 0.12, 'change' => '+0.2%', 'up' => true],
    ['name' => 'Litecoin', 'symbol' => 'LTC', 'price' => 84.12, 'change' => '+1.5%', 'up' => true],
];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_type'])) {
    $symbol = $_POST['symbol'];
    $amount_usd = floatval($_POST['amount_usd']);
    
    if ($_POST['action_type'] == 'buy' && $amount_usd > 0) {
        if ($user['balance'] >= $amount_usd) {
            $new_balance = $user['balance'] - $amount_usd;
            $pdo->prepare("UPDATE users SET balance = ? WHERE id = ?")->execute([$new_balance, $user_id]);
            
            $coin_price = 1;
            foreach($markets as $m) if($m['symbol'] == $symbol) $coin_price = $m['price'];
            $qty = $amount_usd / $coin_price;

            $stmt = $pdo->prepare("SELECT * FROM user_assets WHERE user_id = ? AND symbol = ?");
            $stmt->execute([$user_id, $symbol]);
            $asset = $stmt->fetch();

            if ($asset) {
                $pdo->prepare("UPDATE user_assets SET quantity = quantity + ? WHERE id = ?")->execute([$qty, $asset['id']]);
            } else {
                $pdo->prepare("INSERT INTO user_assets (user_id, symbol, quantity) VALUES (?, ?, ?)")->execute([$user_id, $symbol, $qty]);
            }
            header("Location: index.php?msg=success");
            exit;
        } else {
            header("Location: index.php?msg=insufficient_balance");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piyasalar | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        .trade-overlay { position: fixed; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.4); z-index: 3000; display:none; align-items:center; justify-content:center; }
        .trade-overlay.active { display: flex; }
    </style>
</head>
<body>
    
    <?php include 'sidebar.php'; ?>

    <main class="main-container">
        
        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'success'): ?>
                <div class="alert alert-success">
                    <span>✅</span> Satın alma işlemi başarıyla tamamlandı.
                </div>
            <?php elseif($_GET['msg'] == 'insufficient_balance'): ?>
                <div class="alert alert-danger">
                    <span>❌</span> Yetersiz bakiye! Lütfen hesabınıza para yatırın.
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <!-- Welcome Banner -->
        <div class="balance-banner">
            <div>
                <h1 style="font-size: 28px; font-weight: 700; margin-bottom: 8px;">Piyasalar</h1>
                <p style="opacity: 0.9; font-size: 14px;">Varlıklarınızı yönetin ve anlık fiyatları takip edin.</p>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 12px; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Toplam Bakiye</p>
                <p style="font-size: 36px; font-weight: 700;">$<?php echo number_format($user['balance'], 2); ?></p>
            </div>
        </div>

        <!-- Market Table -->
        <div class="p-card">
            <div style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 18px; font-weight: 700;">Tüm Varlıklar</h3>
                <span style="font-size: 12px; color: var(--text-muted); background: #f5f5f5; padding: 4px 12px; border-radius: 20px;">Canlı Veri</span>
            </div>
            <div style="overflow-x: auto;">
                <table class="market-table">
                    <thead>
                        <tr>
                            <th>Coin</th>
                            <th>Fiyat</th>
                            <th>24s Değişim</th>
                            <th style="text-align: right;">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($markets as $m): ?>
                        <tr onclick="window.location='view_market.php?symbol=<?php echo $m['symbol']; ?>'" style="cursor: pointer;">
                            <td>
                                <div class="coin-info">
                                    <div class="coin-icon"><?php echo substr($m['symbol'], 0, 1); ?></div>
                                    <div>
                                        <div style="font-weight: 600; font-size: 14px;"><?php echo $m['name']; ?></div>
                                        <div style="font-size: 11px; color: var(--text-muted);"><?php echo $m['symbol']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight: 700; font-size: 14px;">$<?php echo number_format($m['price'], 2); ?></td>
                            <td style="color: <?php echo $m['up'] ? 'var(--success)' : 'var(--danger)'; ?>; font-weight: 600; font-size: 14px;">
                                <?php echo $m['change']; ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button onclick="event.stopPropagation(); openTrade('<?php echo $m['symbol']; ?>', <?php echo $m['price']; ?>)" class="btn-buy" style="background: #f5f5f5; color: var(--text-main);">Hızlı Al</button>
                                    <a href="view_market.php?symbol=<?php echo $m['symbol']; ?>" class="btn-buy" style="text-decoration: none; display: flex; align-items: center;">Piyasa</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Trade Modal -->
    <div class="trade-overlay" id="tradeModal" onclick="if(event.target == this) closeTrade()">
        <div class="glass" style="width: 100%; max-width: 440px; padding: 32px; position: relative; border-radius: 24px;">
            <div onclick="closeTrade()" style="position: absolute; right: 24px; top: 24px; cursor: pointer; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; background: #f5f5f5; border-radius: 50%; color: var(--text-muted);">&times;</div>
            
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 24px;">
                <div id="modalIcon" style="width: 48px; height: 48px; background: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 20px;">B</div>
                <div>
                    <h2 id="modalTitle" style="font-size: 22px; font-weight: 700; margin: 0;">Bitcoin Satın Al</h2>
                    <p id="modalPrice" style="color: var(--primary); font-weight: 600; font-size: 14px; margin: 0;">$64,231.50</p>
                </div>
            </div>

            <form method="POST">
                <input type="hidden" name="symbol" id="modalSymbol">
                <input type="hidden" name="action_type" value="buy">
                
                <div style="margin-bottom: 24px; background: #f8fafc; padding: 20px; border-radius: 16px; border: 1px solid var(--border);">
                    <label style="display: block; margin-bottom: 12px; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Yatırım Tutarı (USD)</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 0; top: 50%; transform: translateY(-50%); font-size: 24px; font-weight: 700; color: var(--text-main);">$</span>
                        <input type="number" name="amount_usd" style="width: 100%; padding: 10px 10px 10px 25px; border: none; background: transparent; font-size: 32px; font-weight: 700; color: var(--text-main); outline: none;" placeholder="0.00" step="0.01" required autofocus>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--border);">
                        <span style="font-size: 12px; color: var(--text-muted);">Mevcut Bakiyeniz</span>
                        <span style="font-size: 12px; font-weight: 700; color: var(--text-main);">$<?php echo number_format($user['balance'], 2); ?></span>
                    </div>
                </div>

                <button type="submit" class="btn-premium" style="width: 100%; height: 56px; font-size: 16px;">İşlemi Onayla ve Al</button>
                <p style="text-align: center; font-size: 12px; color: var(--text-muted); margin-top: 16px;">Bu işlem anında gerçekleşir ve geri alınamaz.</p>
            </form>
        </div>
    </div>

    <script>
        function openTrade(symbol, price) {
            document.getElementById('modalSymbol').value = symbol;
            document.getElementById('modalTitle').innerText = symbol + ' Satın Al';
            document.getElementById('modalIcon').innerText = symbol.charAt(0);
            document.getElementById('modalPrice').innerText = 'Güncel Fiyat: $' + price.toLocaleString();
            document.getElementById('tradeModal').classList.add('active');
        }
        function closeTrade() {
            document.getElementById('tradeModal').classList.remove('active');
        }
    </script>
</body>
</html>
