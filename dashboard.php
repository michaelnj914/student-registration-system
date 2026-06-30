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
  <title>Admin Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/dashboard.css" />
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
    <a href="dashboard.php" class="nav-item active"><span class="nav-icon">👥</span> Students</a>
    <a href="reports.php" class="nav-item"><span class="nav-icon">📊</span> Reports</a>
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

  <!-- TOPBAR -->
  <div class="topbar">
    <div>
      <div class="page-title">Student List</div>
      <div class="page-sub">Manage all registered students</div>
    </div>
    <button class="logout-btn" id="btnLogout">🚪 Log out</button>
  </div>

  <!-- CONTENT -->
  <div class="content">

    <!-- STAT CARDS -->
    <div class="stat-cards">

      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon blue">👥</div>
        </div>
        <div class="stat-num" id="statTotal">—</div>
        <div class="stat-lbl">Total Students</div>
        <div class="stat-sub green" id="statTotalSub">Loading...</div>
      </div>

      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon green">✅</div>
          <span class="stat-badge up" id="statEnrolledPct">—%</span>
        </div>
        <div class="stat-num" id="statEnrolled">—</div>
        <div class="stat-lbl">Enrolled</div>
        <div class="stat-sub green">↑ of total students</div>
      </div>

      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon amber">⏳</div>
          <span class="stat-badge warn">Needs review</span>
        </div>
        <div class="stat-num" id="statPending">—</div>
        <div class="stat-lbl">Pending</div>
        <div class="stat-sub warn">⚠ Awaiting action</div>
      </div>

      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon red">❌</div>
          <span class="stat-badge danger" id="statRejectedPct">—%</span>
        </div>
        <div class="stat-num" id="statRejected">—</div>
        <div class="stat-lbl">Rejected</div>
        <div class="stat-sub muted">— of total students</div>
      </div>

    </div>

    <!-- TOOLBAR -->
    <div class="toolbar">
      <div class="search-wrap">
        <span class="search-icon">🔍</span>
        <input type="text" id="searchInput" placeholder="Search by name or course..." />
      </div>
      <select id="courseFilter">
        <option value="">All Courses</option>
        <option value="BS Computer Science">BS Computer Science</option>
        <option value="BS Information Technology">BS Information Technology</option>
        <option value="BS Nursing">BS Nursing</option>
        <option value="BS Education">BS Education</option>
        <option value="BS Accountancy">BS Accountancy</option>
      </select>
      <select id="statusFilter">
        <option value="">All Statuses</option>
        <option value="Pending">Pending</option>
        <option value="Enrolled">Enrolled</option>
        <option value="Rejected">Rejected</option>
      </select>
      <button class="btn-search" id="btnSearch">Search</button>
    </div>

    <!-- TABLE -->
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Student</th>
            <th>Course</th>
            <th>Year</th>
            <th>Registered</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="studentTableBody">
          <tr><td colspan="7" style="text-align:center; padding: 24px;">Loading...</td></tr>
        </tbody>
      </table>

      <!-- PAGINATION -->
      <div class="pagination" id="pagination"></div>
    </div>

  </div>
</div>

<!-- VIEW DETAIL MODAL -->
<dialog id="viewModal">
  <div class="modal-header">
    <h3>Student Details</h3>
    <button id="closeModal">✕</button>
  </div>
  <div class="modal-body" id="modalBody"></div>
</dialog>

<script src="assets/js/dashboard.js"></script>
</body>
</html>