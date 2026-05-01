<?php
// Admin Sidebar Partial
?>
<div class="sidebar glass" style="width: 280px; height: calc(100vh - 40px); position: fixed; left: 20px; top: 20px; padding: 30px; display: flex; flex-direction: column; border-color: var(--secondary);">
    <div style="margin-bottom: 40px;">
        <h2 style="color: var(--secondary); font-size: 24px;">CryptoX Admin</h2>
    </div>
    
    <nav style="flex: 1;">
        <a href="dashboard.php" class="nav-link-admin <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            Panel Özeti
        </a>
        <a href="users.php" class="nav-link-admin <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
            Müşteri Yönetimi
        </a>
        <a href="deposits.php" class="nav-link-admin <?php echo basename($_SERVER['PHP_SELF']) == 'deposits.php' ? 'active' : ''; ?>">
            Yatırma Talepleri
        </a>
        <a href="withdrawals.php" class="nav-link-admin <?php echo basename($_SERVER['PHP_SELF']) == 'withdrawals.php' ? 'active' : ''; ?>">
            Çekme Talepleri
        </a>
    </nav>

    <div style="margin-top: auto; padding-top: 20px; border-top: 1px solid var(--border);">
        <a href="../logout.php" style="color: var(--danger); text-decoration: none; font-size: 14px; font-weight: 600;">Oturumu Kapat</a>
    </div>
</div>

<style>
.nav-link-admin {
    display: block;
    padding: 12px 16px;
    color: var(--text-muted);
    text-decoration: none;
    border-radius: 10px;
    margin-bottom: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
}
.nav-link-admin:hover {
    background: rgba(255, 255, 255, 0.05);
    color: white;
}
.nav-link-admin.active {
    background: rgba(112, 0, 255, 0.2);
    color: var(--secondary);
    border: 1px solid rgba(112, 0, 255, 0.3);
}
</style>
