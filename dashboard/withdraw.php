<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$message = '';
$type = 'success';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'] ?? 0;
    $method = $_POST['method'] ?? '';
    $card_type = $_POST['card_type'] ?? null;
    $card_holder = $_POST['card_holder'] ?? null;
    $address = $_POST['address'] ?? '';

    if ($amount > $user['balance']) {
        $message = "Yetersiz bakiye.";
        $type = 'danger';
    } elseif ($amount <= 0) {
        $message = "Geçersiz tutar.";
        $type = 'danger';
    } else {
        $stmt = $pdo->prepare("INSERT INTO withdrawals (user_id, amount, method, card_type, card_holder_name, target_address, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$user_id, $amount, $method, $card_type, $card_holder, $address])) {
            $new_balance = $user['balance'] - $amount;
            $pdo->prepare("UPDATE users SET balance = ? WHERE id = ?")->execute([$new_balance, $user_id]);
            $message = "Çekim talebiniz başarıyla oluşturuldu. İşleminiz sıraya alındı.";
            $user['balance'] = $new_balance;
            $type = 'success';
        }
    }
}

$card_options = [
    'Gold Card' => 'Düşük limitli standart gold avantajları.',
    'Platinum Card' => 'Yüksek limitli özel platinum ayrıcalıkları.',
    'Business Card' => 'Kurumsal işlemler için hızlı transfer.',
    'Business Gold Card' => 'Kurumsal gold avantajları.',
    'Business Platinum Card' => 'En üst düzey kurumsal kart hizmeti.',
    'Maxi Card' => 'Sınırsız çekim ve öncelikli işlem.'
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Para Çek | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        .card-option {
            background: white;
            border: 2px solid var(--border);
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .card-option:hover {
            border-color: var(--primary);
            transform: translateX(5px);
        }
        .card-option.active {
            border-color: var(--primary);
            background: var(--primary-glow);
        }
        .card-checkbox {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid var(--border);
            margin-right: 15px;
            position: relative;
            background: white;
        }
        .card-option.active .card-checkbox {
            border-color: var(--primary);
        }
        .card-option.active .card-checkbox::after {
            content: '';
            position: absolute;
            top: 4px;
            left: 4px;
            width: 10px;
            height: 10px;
            background: var(--primary);
            border-radius: 50%;
        }
        .method-btn {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            border: 2px solid var(--border);
            background: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .method-btn.active {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-glow);
        }
    </style>
</head>
<body>
    
    <?php include 'sidebar.php'; ?>

    <main class="main-container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;">
            <div>
                <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 8px;">Para Çekme</h2>
                <p style="color: var(--text-muted);">Varlıklarınızı dilediğiniz yöntemle güvenle çekin.</p>
            </div>
            <div class="glass" style="padding: 20px 30px; border-radius: 20px; text-align: right;">
                <p style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Mevcut Bakiyeniz</p>
                <p style="font-size: 24px; font-weight: 700; color: var(--primary);">$<?php echo number_format($user['balance'], 2); ?></p>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $type; ?>">
                <span><?php echo $type == 'success' ? '✅' : '❌'; ?></span>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px;">
            <!-- Left: Method Selection -->
            <div>
                <div class="glass" style="padding: 35px; border-radius: 24px;">
                    <h3 style="margin-bottom: 25px; font-size: 18px; font-weight: 700;">Çekim Yöntemi</h3>
                    <div style="display: flex; gap: 15px; margin-bottom: 30px;">
                        <button type="button" onclick="toggleMethod('credit_card')" id="btn-card" class="method-btn active">Kredi Kartı / IBAN</button>
                        <button type="button" onclick="toggleMethod('crypto')" id="btn-crypto" class="method-btn">Kripto (USDT)</button>
                    </div>

                    <form method="POST" id="withdrawForm">
                        <input type="hidden" name="method" id="selectedMethod" value="credit_card">
                        <input type="hidden" name="card_type" id="selectedCardType" value="">

                        <div style="margin-bottom: 25px;">
                            <label style="display: block; margin-bottom: 10px; color: var(--text-main); font-size: 14px; font-weight: 600;">Çekilecek Tutar (USD)</label>
                            <input type="number" name="amount" class="input-premium" placeholder="0.00" step="0.01" required>
                        </div>

                        <div id="cryptoInput" style="display: none; margin-bottom: 25px;">
                            <label style="display: block; margin-bottom: 10px; color: var(--text-main); font-size: 14px; font-weight: 600;">Cüzdan Adresi (USDT-TRC20)</label>
                            <input type="text" name="address" id="cryptoAddr" class="input-premium" placeholder="T...">
                        </div>

                        <div id="cardInputs">
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 10px; color: var(--text-main); font-size: 14px; font-weight: 600;">IBAN / Kart Numarası</label>
                                <input type="text" name="address" id="cardNum" class="input-premium" placeholder="TR...">
                            </div>
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 10px; color: var(--text-main); font-size: 14px; font-weight: 600;">Alıcı İsim Soyisim</label>
                                <input type="text" name="card_holder" class="input-premium" placeholder="AD SOYAD">
                            </div>
                        </div>

                        <button type="submit" class="btn-premium" style="width: 100%; height: 56px; margin-top: 10px;">Çekim Talebi Oluştur</button>
                    </form>
                </div>
            </div>

            <!-- Right: Card Tiers -->
            <div id="cardTierList">
                <h3 style="margin-bottom: 25px; font-size: 18px; font-weight: 700;">Gönderilecek Kart Tipi</h3>
                <?php foreach($card_options as $title => $desc): ?>
                    <div class="card-option" onclick="selectCardType('<?php echo $title; ?>', this)">
                        <div class="card-checkbox"></div>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; color: var(--text-main); font-size: 15px;"><?php echo $title; ?></div>
                            <div style="font-size: 12px; color: var(--text-muted);"><?php echo $desc; ?></div>
                        </div>
                        <div style="width: 40px; height: 40px; background: #f8fafc; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;">💳</div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <script>
        function toggleMethod(m) {
            document.getElementById('selectedMethod').value = m;
            const btnCrypto = document.getElementById('btn-crypto');
            const btnCard = document.getElementById('btn-card');
            const cryptoInput = document.getElementById('cryptoInput');
            const cardInputs = document.getElementById('cardInputs');
            const tierList = document.getElementById('cardTierList');

            if(m === 'crypto') {
                btnCrypto.classList.add('active');
                btnCard.classList.remove('active');
                cryptoInput.style.display = 'block';
                cardInputs.style.display = 'none';
                tierList.style.opacity = '0.3';
                tierList.style.pointerEvents = 'none';
                document.getElementById('cryptoAddr').required = true;
                document.getElementById('cardNum').required = false;
            } else {
                btnCard.classList.add('active');
                btnCrypto.classList.remove('active');
                cryptoInput.style.display = 'none';
                cardInputs.style.display = 'block';
                tierList.style.opacity = '1';
                tierList.style.pointerEvents = 'all';
                document.getElementById('cryptoAddr').required = false;
                document.getElementById('cardNum').required = true;
            }
        }

        function selectCardType(type, el) {
            document.querySelectorAll('.card-option').forEach(c => c.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('selectedCardType').value = type;
        }
    </script>
</body>
</html>
