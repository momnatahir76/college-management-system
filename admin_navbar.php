<?php
// Fallback check to safely grab user session parameters if already authenticated
$admin_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin';
?>
<div class="navbar">
    <h2>Academic Portal Control</h2>
    <div class="navbar-user">
        <div class="user-avatar">
            <?php echo strtoupper(substr($admin_name, 0, 1)); ?>
        </div>
        <span style="font-weight: 600; color: var(--text-main);">Hi, <?php echo htmlspecialchars($admin_name); ?></span>
        <a href="../logout.php" class="dropdown-item text-danger">
    <i class="fa-solid fa-right-from-bracket me-2"></i> Secure Logout
</a>
    </div>
</div>