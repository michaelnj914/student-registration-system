<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Settings</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/dashboard.css" />
  <link rel="stylesheet" href="assets/css/settings.css" />
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">Edu<span>Reg</span></div>
    <div class="brand-sub">Admin Panel</div>
  </div>

  <div class="nav-section">
    <div class="nav-label">Main Menu</div>
    <a href="dashboard.php" class="nav-item"><span class="nav-icon">👥</span> Students</a>
    <a href="reports.php" class="nav-item"><span class="nav-icon">📊</span> Reports</a>
    <a href="settings.php" class="nav-item active"><span class="nav-icon">⚙️</span> Settings</a>
  </div>

  <div class="sidebar-footer">
    <div class="admin-info">
      <div class="admin-avatar"><?php echo strtoupper(substr($_SESSION['admin'], 0, 2)); ?></div>
      <div>
        <div class="admin-name"><?php echo $_SESSION['admin']; ?></div>
        <div class="admin-role">Administrator</div>
      </div>
    </div>
  </div>
</aside>

<!-- MAIN -->
<div class="main">

  <div class="topbar">
    <div>
      <div class="page-title">Settings</div>
      <div class="page-sub">Manage your account settings</div>
    </div>
    <button class="logout-btn" id="btnLogout">🚪 Log out</button>
  </div>

  <div class="content">

    <div class="settings-card">
      <div class="settings-card-header">
        <h3>Change Password</h3>
        <p>Update your account password regularly to keep it secure</p>
      </div>

      <form id="changePasswordForm">
        <div class="form-group">
          <label>Current Password</label>
          <input type="password" id="currentPassword" required />
        </div>

        <div class="form-group">
          <label>New Password</label>
          <input type="password" id="newPassword" required />
        </div>

        <div class="form-group">
          <label>Confirm New Password</label>
          <input type="password" id="confirmPassword" required />
        </div>

        <p id="settingsMessage"></p>

        <button type="submit" id="btnUpdatePassword">Update Password</button>
      </form>
    </div>

    <div class="settings-card">
      <div class="settings-card-header">
        <h3>Account Information</h3>
        <p>Your current admin account details</p>
      </div>

      <div class="info-row">
        <span class="info-label">Username</span>
        <span class="info-value"><?php echo $_SESSION['admin']; ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Role</span>
        <span class="info-value">Administrator</span>
      </div>
    </div>

  </div>
</div>

<script src="assets/js/settings.js"></script>
</body>
</html>