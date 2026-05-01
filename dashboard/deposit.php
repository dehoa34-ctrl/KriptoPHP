<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$message = '';
$type = 'success';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'] ?? 0;
    $method = $_POST['method'] ?? '';
    
    if ($amount > 0 && $method) {
        $stmt = $pdo->prepare("INSERT INTO deposits (user_id, amount, method, status, details) VALUES (?, ?, ?, 'pending', ?)");
        $details = "Yatırma talebi: " . $method;
        if ($stmt->execute([$_SESSION['user_id'], $amount, $method, $details])) {
            $message = "Yatırma talebiniz alındı. Yönetici onayından sonra bakiyenize yansıyacaktır.";
        }
    } else {
        $message = "Lütfen geçerli bir tutar giriniz.";
        $type = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Para Yatır | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        .methods-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .method-card {
            padding: 30px 20px;
            border-radius: 20px;
            background: white;
            border: 2px solid var(--border);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .method-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }
        .method-card.active {
            border-color: var(--primary);
            background: var(--primary-glow);
        }
        .method-card.active::after {
            content: '✓';
            position: absolute;
            top: 12px;
            right: 12px;
            width: 24px;
            height: 24px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }
        .method-icon {
            font-size: 32px;
            margin-bottom: 15px;
            display: inline-block;
        }
    </style>
</head>
<body>
    
    <?php include 'sidebar.php'; ?>

    <main class="main-container" style="max-width: 800px;">
        <div style="margin-bottom: 40px;">
            <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 8px;">Para Yatırma</h2>
            <p style="color: var(--text-muted);">Hızlı ve güvenli ödeme yöntemleriyle bakiyenizi anında güncelleyin.</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $type; ?>">
                <span><?php echo $type == 'success' ? '✅' : '❌'; ?></span>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="methods-grid">
            <div class="method-card active" onclick="selectMethod('bank', this)">
                <span class="method-icon">🏦</span>
                <h4 style="margin-bottom: 5px;">Banka Havalesi</h4>
                <p style="font-size: 12px; color: var(--text-muted);">Manuel Onay (5-30 dk)</p>
            </div>
            <div class="method-card" onclick="selectMethod('credit_card', this)">
                <span class="method-icon">💳</span>
                <h4 style="margin-bottom: 5px;">Kredi Kartı</h4>
                <p style="font-size: 12px; color: var(--text-muted);">Anında Onay</p>
            </div>
            <div class="method-card" onclick="selectMethod('crypto', this)">
                <span class="method-icon">₿</span>
                <h4 style="margin-bottom: 5px;">Kripto Para</h4>
                <p style="font-size: 12px; color: var(--text-muted);">Otomatik Onay</p>
            </div>
        </div>

        <div class="glass" style="padding: 40px; border-radius: 24px;">
            <form method="POST" id="depositForm">
                <input type="hidden" name="method" id="selectedMethod" value="bank">
                
                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 12px; font-size: 13px; font-weight: 600; color: var(--text-main);">Yatırmak İstediğiniz Tutar (USD)</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); font-weight: 600; color: var(--text-muted);">$</span>
                        <input type="number" name="amount" class="input-premium" style="padding-left: 35px;" placeholder="0.00" step="0.01" required>
                    </div>
                </div>

                <div id="methodDetails" style="margin-bottom: 35px; padding: 25px; background: #f8fafc; border-radius: 16px; border: 1px solid var(--border);">
                    <!-- Dynamic details will be here -->
                    <div id="detailsContent">
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <p style="font-weight: 700; color: var(--text-main); margin-bottom: 5px;">Banka Bilgilerimiz</p>
                            <div style="display: flex; justify-content: space-between; font-size: 14px;">
                                <span style="color: var(--text-muted);">Alıcı:</span>
                                <span style="font-weight: 600;">CryptoX Finans A.Ş.</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px;">
                                <span style="color: var(--text-muted);">Banka:</span>
                                <span style="font-weight: 600;">Ziraat Bankası</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px;">
                                <span style="color: var(--text-muted);">IBAN:</span>
                                <span style="font-weight: 600; font-family: monospace;">TR68 0001 0002 0003 0004 0005 06</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; padding-top: 10px; border-top: 1px dashed var(--border);">
                                <span style="color: var(--text-muted);">Açıklama Kodu:</span>
                                <span style="font-weight: 700; color: var(--primary);"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-premium" style="width: 100%; height: 56px; font-size: 16px;">
                    Ödemeyi Onayla ve Bildir
                </button>
            </form>
        </div>
    </main>

    <script>
        function selectMethod(method, el) {
            document.querySelectorAll('.method-card').forEach(c => c.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('selectedMethod').value = method;
            
            const content = document.getElementById('detailsContent');
            if(method === 'bank') {
                content.innerHTML = `
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <p style="font-weight: 700; color: var(--text-main); margin-bottom: 5px;">Banka Bilgilerimiz</p>
                        <div style="display: flex; justify-content: space-between; font-size: 14px;">
                            <span style="color: var(--text-muted);">Alıcı:</span>
                            <span style="font-weight: 600;">CryptoX Finans A.Ş.</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 14px;">
                            <span style="color: var(--text-muted);">Banka:</span>
                            <span style="font-weight: 600;">Ziraat Bankası</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 14px;">
                            <span style="color: var(--text-muted);">IBAN:</span>
                            <span style="font-weight: 600; font-family: monospace;">TR68 0001 0002 0003 0004 0005 06</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 14px; padding-top: 10px; border-top: 1px dashed var(--border);">
                            <span style="color: var(--text-muted);">Açıklama Kodu:</span>
                            <span style="font-weight: 700; color: var(--primary);"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </div>
                    </div>
                `;
            } else if(method === 'credit_card') {
                content.innerHTML = `
                    <p style="font-weight: 700; color: var(--text-main); margin-bottom: 20px;">Kart Bilgileri</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="grid-column: span 2;">
                            <input type="text" class="input-premium" placeholder="0000 0000 0000 0000" maxlength="19">
                        </div>
                        <div style="grid-column: span 2;">
                            <input type="text" class="input-premium" placeholder="Kart Üzerindeki İsim">
                        </div>
                        <input type="text" class="input-premium" placeholder="AA / YY" maxlength="5">
                        <input type="password" class="input-premium" placeholder="CVV" maxlength="3">
                    </div>
                `;
            } else {
                content.innerHTML = `
                    <div style="text-align: center; padding: 10px 0;">
                        <p style="font-weight: 700; color: var(--text-main); margin-bottom: 15px;">USDT (TRC20) Yatırma Adresi</p>
                        <div style="background: white; padding: 15px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 15px;">
                            <p style="color: var(--primary); font-family: monospace; font-weight: 700; word-break: break-all; font-size: 14px;">TNoP5XnE8uY6v7w8Z9a0b1c2d3e4f5g6h7i8j9k0</p>
                        </div>
                        <p style="color: var(--text-muted); font-size: 12px;">Sadece <b>TRC20</b> ağını kullanınız. Yanlış ağ gönderimleri kurtarılamaz.</p>
                    </div>
                `;
            }
        }
    </script>
</body>
</html>
