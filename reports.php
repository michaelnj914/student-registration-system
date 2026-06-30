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
  <title>Reports</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/dashboard.css" />
  <link rel="stylesheet" href="assets/css/reports.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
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
    <a href="reports.php" class="nav-item active"><span class="nav-icon">📊</span> Reports</a>
    <a href="settings.php" class="nav-item"><span class="nav-icon">⚙️</span> Settings</a>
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
      <div class="page-title">Reports</div>
      <div class="page-sub">Visual overview of student registrations</div>
    </div>
    <button class="logout-btn" id="btnLogout">🚪 Log out</button>
  </div>

  <div class="content">

    <!-- ROW 1: Timeline chart full width -->
    <div class="report-card">
      <div class="report-card-header">
        <h3>Registrations (Last 14 Days)</h3>
        <p>Daily new student registrations</p>
      </div>
      <div class="chart-wrap">
        <canvas id="timelineChart"></canvas>
      </div>
    </div>

    <!-- ROW 2: Two charts side by side -->
    <div class="report-grid">
      <div class="report-card">
        <div class="report-card-header">
          <h3>Students per Course</h3>
          <p>Total registrations by course</p>
        </div>
        <div class="chart-wrap">
          <canvas id="courseChart"></canvas>
        </div>
      </div>

      <div class="report-card">
        <div class="report-card-header">
          <h3>Status Breakdown</h3>
          <p>Enrollment status distribution</p>
        </div>
        <div class="chart-wrap">
          <canvas id="statusChart"></canvas>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="assets/js/reports.js"></script>
</body>
</html>