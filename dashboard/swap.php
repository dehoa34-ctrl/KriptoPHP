<?php
require_once '../includes/config.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit; }

$user_id = $_SESSION['user_id'];
$assets = $pdo->prepare("SELECT * FROM user_assets WHERE user_id = ?");
$assets->execute([$user_id]);
$my_assets = $assets->fetchAll();

$message = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $from_symbol = $_POST['from_symbol'];
    $to_symbol = $_POST['to_symbol'];
    $amount = floatval($_POST['amount']); // Bu miktar, 'from_symbol' cinsindendir
    
    // Basit bir fiyat simülasyonu (Gerçek API'den çekilebilir)
    // Şimdilik 1:1 veya rastgele bir oran üzerinden işlem yapılabilir
    $from_price = 1000; // Örnek fiyatlar
    $to_price = 500;
    
    $stmt = $pdo->prepare("SELECT * FROM user_assets WHERE user_id = ? AND symbol = ?");
    $stmt->execute([$user_id, $from_symbol]);
    $my_from_asset = $stmt->fetch();

    if ($my_from_asset && $my_from_asset['quantity'] >= $amount) {
        $converted_qty = ($amount * $from_price) / $to_price;
        
        // 1. Kaynak varlığı azalt
        $pdo->prepare("UPDATE user_assets SET quantity = quantity - ? WHERE id = ?")->execute([$amount, $my_from_asset['id']]);
        
        // 2. Hedef varlığı artır (Veya oluştur)
        $stmt = $pdo->prepare("SELECT id FROM user_assets WHERE user_id = ? AND symbol = ?");
        $stmt->execute([$user_id, $to_symbol]);
        $target_asset = $stmt->fetch();
        
        if ($target_asset) {
            $pdo->prepare("UPDATE user_assets SET quantity = quantity + ? WHERE id = ?")->execute([$converted_qty, $target_asset['id']]);
        } else {
            $pdo->prepare("INSERT INTO user_assets (user_id, symbol, quantity) VALUES (?, ?, ?)")->execute([$user_id, $to_symbol, $converted_qty]);
        }
        $message = "Takas işlemi başarıyla tamamlandı!";
    } else {
        $error = "Yetersiz varlık miktarı.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Takas (Swap) | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body style="background: var(--bg-body);">
    <?php include 'sidebar.php'; ?>
    <main class="main-container">
        <div class="p-card" style="max-width: 600px; margin: 40px auto; padding: 48px; border-radius: 20px;">
            <h2 style="font-size: 32px; font-weight: 800; color: var(--primary); letter-spacing: -1px; margin-bottom: 12px;">Hızlı Takas</h2>
            <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 40px;">Kripto varlıklarınızı saniyeler içinde birbirine dönüştürün.</p>

            <?php if ($message): ?>
                <div style="background: var(--primary-soft); border: 1px solid rgba(0,97,255,0.1); color: var(--primary); padding: 20px; border-radius: 12px; margin-bottom: 30px; font-weight: 600;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div style="background: #fafafa; padding: 24px; border-radius: 16px; margin-bottom: 10px; border: 1px solid var(--border);">
                    <label style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">VERİLECEK</label>
                    <div style="display: flex; gap: 15px; margin-top: 10px;">
                        <input type="number" name="amount" class="input-premium" style="font-size: 20px; font-weight: 700; border:none; background:transparent; padding:0;" placeholder="0.00" step="0.00000001" required>
                        <select name="from_symbol" class="input-premium" style="width: 120px; border-radius: 30px; height: 40px; padding: 0 15px;">
                            <?php foreach($my_assets as $a): ?>
                                <option value="<?php echo $a['symbol']; ?>"><?php echo $a['symbol']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="text-align: center; margin: -15px 0; position: relative; z-index: 2;">
                    <div style="background: white; width: 40px; height: 40px; border-radius: 50%; border: 1px solid var(--border); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: var(--shadow);">↓</div>
                </div>

                <div style="background: #fafafa; padding: 24px; border-radius: 16px; margin-top: 10px; border: 1px solid var(--border);">
                    <label style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">ALINACAK</label>
                    <div style="display: flex; gap: 15px; margin-top: 10px;">
                        <input type="text" class="input-premium" style="font-size: 20px; font-weight: 700; border:none; background:transparent; padding:0;" placeholder="0.00" readonly>
                        <select name="to_symbol" class="input-premium" style="width: 120px; border-radius: 30px; height: 40px; padding: 0 15px;">
                            <option value="BTC">BTC</option>
                            <option value="ETH">ETH</option>
                            <option value="USDT">USDT</option>
                            <option value="SOL">SOL</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-buy" style="width: 100%; margin-top: 30px; padding: 18px; font-size: 16px; border-radius: 12px;">Takası Onayla</button>
            </form>
        </div>
    </main>
</body>
</html>
