<?php
// Sidebar & Header Components
?>
<header class="header">
    <div style="display: flex; align-items: center; gap: 40px;">
        <a href="index.php" class="logo" style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white;">C</div>
            CryptoX
        </a>
        <nav class="nav-links">
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Piyasalar</a>
            <a href="transactions.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'transactions.php' ? 'active' : ''; ?>">İşlemlerim</a>
            <a href="deposit.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'deposit.php' ? 'active' : ''; ?>">Varlık Yatır</a>
        </nav>
    </div>

    <div style="display: flex; align-items: center; gap: 20px;">
        <div style="text-align: right; border-right: 1px solid var(--border); padding-right: 20px;" class="hide-mobile">
            <p style="font-size: 11px; color: var(--text-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">Hesap</p>
            <p style="font-size: 14px; font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>
        <div class="menu-btn" onclick="toggleMenu()" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</header>

<div class="overlay" id="menuOverlay" onclick="toggleMenu()"></div>

<div class="side-menu" id="sideMenu">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <span style="font-weight: 700; font-size: 20px; color: var(--text-main);">Menü</span>
        <div onclick="toggleMenu()" style="cursor: pointer; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; background: #f5f5f5; border-radius: 50%; font-size: 20px; color: var(--text-muted);">&times;</div>
    </div>
    
    <nav style="display: flex; flex-direction: column; gap: 8px;">
        <a href="index.php" class="nav-link-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <span class="icon">📊</span> Ana Panel
        </a>
        <a href="deposit.php" class="nav-link-item <?php echo basename($_SERVER['PHP_SELF']) == 'deposit.php' ? 'active' : ''; ?>">
            <span class="icon">💰</span> Para Yatır
        </a>
        <a href="withdraw.php" class="nav-link-item <?php echo basename($_SERVER['PHP_SELF']) == 'withdraw.php' ? 'active' : ''; ?>">
            <span class="icon">💸</span> Para Çek
        </a>
        <a href="transactions.php" class="nav-link-item <?php echo basename($_SERVER['PHP_SELF']) == 'transactions.php' ? 'active' : ''; ?>">
            <span class="icon">🕒</span> İşlem Geçmişi
        </a>
        <div style="margin: 20px 0; border-top: 1px solid var(--border);"></div>
        <a href="../logout.php" class="nav-link-item" style="color: var(--danger); font-weight: 600;">
            <span class="icon">🚪</span> Oturumu Kapat
        </a>
    </nav>
</div>

<style>
    .nav-links a.active { color: var(--primary); font-weight: 700; }
    .nav-link-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        text-decoration: none;
        color: var(--text-main);
        font-weight: 500;
        border-radius: 12px;
        transition: all 0.2s ease;
    }
    .nav-link-item:hover { background: var(--bg-body); color: var(--primary); }
    .nav-link-item.active { background: var(--primary-glow); color: var(--primary); font-weight: 600; }
    .nav-link-item .icon { font-size: 18px; }

    @media (max-width: 768px) {
        .hide-mobile { display: none; }
        .nav-links { display: none; }
    }
</style>

<script>
function toggleMenu() {
    const menu = document.getElementById('sideMenu');
    const overlay = document.getElementById('menuOverlay');
    menu.classList.toggle('active');
    overlay.classList.toggle('active');
}
</script>
