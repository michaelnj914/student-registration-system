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
  <link rel="stylesheet" href="assets/css/dashboard.css" />
</head>
<body>
<div class="dashboard-wrapper">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-header">
      <h3>EduReg Admin</h3>
      <p><?php echo $_SESSION['admin']; ?></p>
    </div>
    <nav>
      <a href="dashboard.php" class="nav-item active">Students</a>
      <a href="reports.php" class="nav-item">Reports</a>
      <a href="settings.php" class="nav-item">Settings</a>
      <a href="#" class="nav-item" id="btnLogout">Log out</a>
    </nav>
  </aside>

  <!-- MAIN -->
  <main class="main-content">

    <div class="page-header">
      <h2>Student List</h2>
      <p>Manage all registered students</p>
    </div>

    <!-- STAT CARDS -->
    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-label">Total Students</div>
        <div class="stat-value" id="statTotal">—</div>
      </div>
      <div class="stat-card enrolled">
        <div class="stat-label">Enrolled</div>
        <div class="stat-value" id="statEnrolled">—</div>
      </div>
      <div class="stat-card pending">
        <div class="stat-label">Pending</div>
        <div class="stat-value" id="statPending">—</div>
      </div>
      <div class="stat-card rejected">
        <div class="stat-label">Rejected</div>
        <div class="stat-value" id="statRejected">—</div>
      </div>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar">
      <input type="text" id="searchInput" placeholder="Search by name or course..." />
      <select id="courseFilter">
        <option value="">All courses</option>
        <option value="BS Computer Science">BS Computer Science</option>
        <option value="BS Information Technology">BS Information Technology</option>
        <option value="BS Nursing">BS Nursing</option>
        <option value="BS Education">BS Education</option>
        <option value="BS Accountancy">BS Accountancy</option>
      </select>
      <select id="statusFilter">
        <option value="">All statuses</option>
        <option value="Pending">Pending</option>
        <option value="Enrolled">Enrolled</option>
        <option value="Rejected">Rejected</option>
      </select>
      <button id="btnSearch">Search</button>
    </div>

    <!-- TABLE -->
    <table id="studentTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Course</th>
          <th>Year</th>
          <th>Email</th>
          <th>Registered</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="studentTableBody">
        <tr><td colspan="8">Loading...</td></tr>
      </tbody>
    </table>

    <!-- PAGINATION -->
    <div class="pagination" id="pagination"></div>

  </main>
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