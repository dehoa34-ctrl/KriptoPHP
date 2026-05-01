<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$symbol = $_GET['symbol'] ?? 'BTC';
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Mock market data for the header
$markets = [
    'BTC' => ['name' => 'Bitcoin', 'price' => 64231.50, 'change' => '+2.4%'],
    'ETH' => ['name' => 'Ethereum', 'price' => 3452.12, 'change' => '-1.2%'],
    'SOL' => ['name' => 'Solana', 'price' => 145.67, 'change' => '+5.8%'],
    'BNB' => ['name' => 'Binance Coin', 'price' => 589.45, 'change' => '+0.8%'],
    'XRP' => ['name' => 'Ripple', 'price' => 0.61, 'change' => '-0.4%'],
];

$coin = $markets[$symbol] ?? ['name' => $symbol, 'price' => 0, 'change' => '0%'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $symbol; ?> Analizi | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        .market-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 24px;
            height: calc(100vh - 140px);
            min-height: 700px;
        }
        .chart-container {
            background: white;
            border-radius: 24px;
            border: 1px solid var(--border);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
            height: 100%;
        }
        .tradingview-widget-container {
            flex: 1;
            width: 100%;
            height: 100%;
        }
        .trades-list {
            font-size: 12px;
            width: 100%;
        }
        .trades-list th { color: var(--text-muted); text-align: left; padding-bottom: 10px; text-transform: uppercase; font-size: 10px; letter-spacing: 0.5px; }
        .trades-list td { padding: 4px 0; font-family: 'Monaco', 'Consolas', monospace; }
        .trade-buy { color: var(--success); }
        .trade-sell { color: var(--danger); }
        
        .recent-trades-container {
            background: white;
            padding: 24px;
            border-radius: 24px;
            border: 1px solid var(--border);
            flex: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        @media (max-width: 1200px) {
            .market-grid {
                grid-template-columns: 1fr;
                height: auto;
            }
        }
    </style>
</head>
<body>
    
    <?php include 'sidebar.php'; ?>

    <main class="main-container" style="max-width: 1600px; margin-top: 84px;">
        <!-- Market Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; background: white; padding: 20px 32px; border-radius: 20px; border: 1px solid var(--border); box-shadow: var(--shadow);">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 54px; height: 54px; background: var(--primary); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 24px; box-shadow: 0 4px 12px var(--primary-glow);">
                    <?php echo substr($symbol, 0, 1); ?>
                </div>
                <div>
                    <h2 style="margin: 0; font-size: 22px; font-weight: 700;"><?php echo $coin['name']; ?> <span style="color: var(--text-muted); font-weight: 400; font-size: 14px;"><?php echo $symbol; ?>/USDT</span></h2>
                    <div style="display: flex; gap: 15px; margin-top: 4px;">
                        <span style="font-weight: 700; color: var(--primary); font-size: 18px;">$<?php echo number_format($coin['price'], 2); ?></span>
                        <span style="color: <?php echo strpos($coin['change'], '+') !== false ? 'var(--success)' : 'var(--danger)'; ?>; font-weight: 600; font-size: 14px; background: <?php echo strpos($coin['change'], '+') !== false ? 'rgba(2, 192, 118, 0.1)' : 'rgba(248, 73, 96, 0.1)'; ?>; padding: 2px 8px; border-radius: 6px;">
                            <?php echo $coin['change']; ?>
                        </span>
                    </div>
                </div>
            </div>
            <div style="display: flex; gap: 40px;" class="hide-mobile">
                <div style="border-left: 1px solid var(--border); padding-left: 20px;">
                    <p style="font-size: 10px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px; font-weight: 600;">24s Yüksek</p>
                    <p style="font-weight: 700; margin: 0; color: var(--text-main);">$<?php echo number_format($coin['price'] * 1.05, 2); ?></p>
                </div>
                <div style="border-left: 1px solid var(--border); padding-left: 20px;">
                    <p style="font-size: 10px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px; font-weight: 600;">24s Düşük</p>
                    <p style="font-weight: 700; margin: 0; color: var(--text-main);">$<?php echo number_format($coin['price'] * 0.98, 2); ?></p>
                </div>
                <div style="border-left: 1px solid var(--border); padding-left: 20px;">
                    <p style="font-size: 10px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px; font-weight: 600;">24s Hacim</p>
                    <p style="font-weight: 700; margin: 0; color: var(--text-main);">$4.2B</p>
                </div>
            </div>
            <a href="index.php" class="btn-premium" style="background: #f8fafc; color: var(--text-main); border: 1px solid var(--border);">
                <span style="font-size: 18px;">&larr;</span> Geri Dön
            </a>
        </div>

        <div class="market-grid">
            <!-- Left: Chart -->
            <div class="chart-container">
                <div class="tradingview-widget-container" id="tv_container">
                    <script type="text/javascript" src="https://s3.tradingview.com/tv.js"></script>
                    <script type="text/javascript">
                    new TradingView.widget(
                    {
                        "autosize": true,
                        "symbol": "BINANCE:<?php echo $symbol; ?>USDT",
                        "interval": "D",
                        "timezone": "Etc/UTC",
                        "theme": "light",
                        "style": "1",
                        "locale": "tr",
                        "toolbar_bg": "#f1f3f6",
                        "enable_publishing": false,
                        "hide_side_toolbar": false,
                        "allow_symbol_change": true,
                        "container_id": "tv_container"
                    }
                    );
                    </script>
                </div>
            </div>

            <!-- Right: Trading & Info Panel -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Trade Form -->
                <div class="glass" style="padding: 32px; border-radius: 24px;">
                    <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                        <span style="width: 8px; height: 8px; background: var(--primary); border-radius: 50%;"></span>
                        Hızlı İşlem
                    </h3>
                    
                    <div style="display: flex; gap: 10px; margin-bottom: 24px; background: #f8fafc; padding: 6px; border-radius: 12px; border: 1px solid var(--border);">
                        <button id="buyTab" onclick="switchTab('buy')" style="flex: 1; padding: 12px; border-radius: 10px; border: none; background: white; font-weight: 700; color: var(--success); box-shadow: var(--shadow);">Satın Al</button>
                        <button id="sellTab" onclick="switchTab('sell')" style="flex: 1; padding: 12px; border-radius: 10px; border: none; background: transparent; font-weight: 600; color: var(--text-muted);">Sat</button>
                    </div>

                    <form action="index.php" method="POST">
                        <input type="hidden" name="symbol" value="<?php echo $symbol; ?>">
                        <input type="hidden" name="action_type" id="action_type" value="buy">
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 12px; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Yatırım Tutarı (USD)</label>
                            <div style="position: relative;">
                                <span style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); font-weight: 700; font-size: 18px; color: var(--text-main);">$</span>
                                <input type="number" name="amount_usd" class="input-premium" style="padding-left: 35px; font-size: 20px; font-weight: 700;" placeholder="0.00" step="0.01" required>
                            </div>
                        </div>

                        <div style="background: #f8fafc; padding: 18px; border-radius: 16px; margin-bottom: 24px; border: 1px solid var(--border);">
                            <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 8px;">
                                <span style="color: var(--text-muted);">Cüzdan Bakiyesi:</span>
                                <span style="font-weight: 700; color: var(--text-main);">$<?php echo number_format($user['balance'], 2); ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 12px;">
                                <span id="label_qty" style="color: var(--text-muted);">Tahmini Alınacak:</span>
                                <span id="calcQty" style="font-weight: 700; color: var(--primary);">0.00 <?php echo $symbol; ?></span>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn" class="btn-premium" style="width: 100%; height: 60px; font-size: 16px;">Hemen Satın Al</button>
                    </form>
                </div>

                <!-- Recent Trades -->
                <div class="recent-trades-container">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                        Son İşlemler
                        <span style="font-size: 10px; color: var(--success); background: rgba(2, 192, 118, 0.1); padding: 2px 8px; border-radius: 4px; font-weight: 600;">CANLI</span>
                    </h3>
                    <div style="flex: 1; overflow-y: auto;">
                        <table class="trades-list">
                            <thead>
                                <tr>
                                    <th>Fiyat</th>
                                    <th>Miktar</th>
                                    <th style="text-align: right;">Zaman</th>
                                </tr>
                            </thead>
                            <tbody id="tradesBody">
                                <!-- JS will populate this -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const price = <?php echo $coin['price']; ?>;
        const symbol = "<?php echo $symbol; ?>";
        
        // Tab switching
        function switchTab(type) {
            const buyTab = document.getElementById('buyTab');
            const sellTab = document.getElementById('sellTab');
            const submitBtn = document.getElementById('submitBtn');
            const labelQty = document.getElementById('label_qty');
            const actionInput = document.getElementById('action_type');

            if(type === 'buy') {
                buyTab.style.background = 'white';
                buyTab.style.color = 'var(--success)';
                buyTab.style.boxShadow = 'var(--shadow)';
                sellTab.style.background = 'transparent';
                sellTab.style.color = 'var(--text-muted)';
                sellTab.style.boxShadow = 'none';
                submitBtn.innerText = 'Hemen Satın Al';
                submitBtn.style.background = 'var(--primary)';
                labelQty.innerText = 'Tahmini Alınacak:';
                actionInput.value = 'buy';
            } else {
                sellTab.style.background = 'white';
                sellTab.style.color = 'var(--danger)';
                sellTab.style.boxShadow = 'var(--shadow)';
                buyTab.style.background = 'transparent';
                buyTab.style.color = 'var(--text-muted)';
                buyTab.style.boxShadow = 'none';
                submitBtn.innerText = 'Hemen Sat';
                submitBtn.style.background = 'var(--danger)';
                labelQty.innerText = 'Tahmini Satılacak:';
                actionInput.value = 'sell';
            }
        }

        // Calculation logic
        document.querySelector('input[name="amount_usd"]').addEventListener('input', function(e) {
            const val = e.target.value;
            if(val > 0) {
                const qty = val / price;
                document.getElementById('calcQty').innerText = qty.toFixed(8) + ' ' + symbol;
            } else {
                document.getElementById('calcQty').innerText = '0.00 ' + symbol;
            }
        });

        // Simulate live trades
        const tradesBody = document.getElementById('tradesBody');
        function addTrade() {
            const isBuy = Math.random() > 0.45;
            const tradePrice = (price + (Math.random() - 0.5) * (price * 0.001)).toFixed(2);
            const amount = (Math.random() * 2).toFixed(4);
            const time = new Date().toLocaleTimeString('tr-TR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="${isBuy ? 'trade-buy' : 'trade-sell'}">${tradePrice}</td>
                <td>${amount}</td>
                <td style="text-align: right; color: var(--text-muted);">${time}</td>
            `;
            
            tradesBody.insertBefore(tr, tradesBody.firstChild);
            if(tradesBody.children.length > 15) tradesBody.removeChild(tradesBody.lastChild);
        }

        // Initial trades
        for(let i=0; i<12; i++) addTrade();
        // New trades every 1-3 seconds
        setInterval(addTrade, Math.random() * 2000 + 1000);
    </script>
</body>
</html>
