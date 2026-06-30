let currentPage = 1; // track current page

// Load everything when page opens
document.addEventListener("DOMContentLoaded", function () {
  loadStats();
  loadStudents();
});

// Search button
document.getElementById("btnSearch").addEventListener("click", function () {
  currentPage = 1; // reset to page 1 on new search
  loadStudents();
});

// Logout — same as before
document
  .getElementById("btnLogout")
  .addEventListener("click", async function (e) {
    e.preventDefault();
    const response = await fetch("api/users_service.php", {
      method: "POST",
      headers: { apicommand: "logout" },
    });
    const data = await response.json();
    if (data.success) {
      localStorage.removeItem("loggedInUser");
      window.location.href = "index.html";
    }
  });

// Close modal
document.getElementById("closeModal").addEventListener("click", function () {
  document.getElementById("viewModal").close();
});

// ---- LOAD STAT CARDS ----
async function loadStats() {
  const response = await fetch("api/student_service.php", {
    method: "POST",
    headers: { apicommand: "get-stats" },
  });
  const data = await response.json();

  if (data.success) {
    const total = data.result.total || 0;
    const enrolled = data.result.enrolled || 0;
    const pending = data.result.pending || 0;
    const rejected = data.result.rejected || 0;

    document.getElementById("statTotal").textContent = total;
    document.getElementById("statEnrolled").textContent = enrolled;
    document.getElementById("statPending").textContent = pending;
    document.getElementById("statRejected").textContent = rejected;

    document.getElementById("statTotalSub").textContent =
      total + " registered overall";

    // Calculate percentages
    const enrolledPct = total > 0 ? Math.round((enrolled / total) * 100) : 0;
    const rejectedPct = total > 0 ? Math.round((rejected / total) * 100) : 0;

    document.getElementById("statEnrolledPct").textContent = enrolledPct + "%";
    document.getElementById("statRejectedPct").textContent = rejectedPct + "%";
  }
}

// ---- LOAD STUDENTS ----
async function loadStudents() {
  const search = document.getElementById("searchInput").value;
  const status = document.getElementById("statusFilter").value;
  const course = document.getElementById("courseFilter").value;

  const formData = new FormData();
  formData.append("search", search);
  formData.append("status", status);
  formData.append("course", course);
  formData.append("page", currentPage); // send current page number

  const response = await fetch("api/student_service.php", {
    method: "POST",
    body: formData,
    headers: { apicommand: "get-student-list" },
  });

  const data = await response.json();
  const tbody = document.getElementById("studentTableBody");

  if (data.success) {
    tbody.innerHTML = "";

    // Calculate row number based on current page
    const startNumber = (currentPage - 1) * 10 + 1;

    data.result.forEach(function (student, index) {
      // Badge color based on status — same idea as OJT
      let badgeClass = "";
      if (student.status === "Enrolled") badgeClass = "badge-enrolled";
      if (student.status === "Pending") badgeClass = "badge-pending";
      if (student.status === "Rejected") badgeClass = "badge-rejected";

      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${startNumber + index}</td>
        <td>${student.firstName} ${student.lastName}</td>
        <td>${student.course}</td>
        <td>${student.yearLevel}</td>
        <td>${student.email}</td>
        <td>${student.dateRegistered}</td>
        <td>
          <select class="status-select" data-id="${student.id}">
            <option ${student.status == "Pending" ? "selected" : ""}>Pending</option>
            <option ${student.status == "Enrolled" ? "selected" : ""}>Enrolled</option>
            <option ${student.status == "Rejected" ? "selected" : ""}>Rejected</option>
          </select>
        </td>
        <td>
          <button class="btn-view"   data-student='${JSON.stringify(student)}'>👁</button>
          <button class="btn-delete" data-id="${student.id}">🗑</button>
        </td>
      `;
      tbody.appendChild(row);
    });

    attachDeleteEvents();
    attachStatusEvents();
    attachViewEvents();
    renderPagination(data.totalPages, data.currentPage, data.totalRows);
  } else {
    tbody.innerHTML =
      "<tr><td colspan='8' style='text-align:center; color:#888;'>No students found.</td></tr>";
    document.getElementById("pagination").innerHTML = "";
  }
}

// ---- PAGINATION BUTTONS ----
function renderPagination(totalPages, currentPage, totalRows) {
  const container = document.getElementById("pagination");
  container.innerHTML = "";

  if (totalPages <= 1) return; // no pagination needed

  const info = document.createElement("span");
  info.className = "page-info";
  info.textContent = `Page ${currentPage} of ${totalPages} (${totalRows} students)`;
  container.appendChild(info);

  // Previous button
  const prevBtn = document.createElement("button");
  prevBtn.textContent = "← Prev";
  prevBtn.disabled = currentPage === 1;
  prevBtn.addEventListener("click", function () {
    goToPage(currentPage - 1);
  });
  container.appendChild(prevBtn);

  // Page number buttons
  for (let i = 1; i <= totalPages; i++) {
    const btn = document.createElement("button");
    btn.textContent = i;
    if (i === currentPage) btn.classList.add("active-page");
    btn.addEventListener("click", function () {
      goToPage(i);
    });
    container.appendChild(btn);
  }

  // Next button
  const nextBtn = document.createElement("button");
  nextBtn.textContent = "Next →";
  nextBtn.disabled = currentPage === totalPages;
  nextBtn.addEventListener("click", function () {
    goToPage(currentPage + 1);
  });
  container.appendChild(nextBtn);
}

function goToPage(page) {
  currentPage = page;
  loadStudents();
  window.scrollTo(0, 0); // scroll back to top
}

// ---- VIEW DETAIL MODAL ----
function attachViewEvents() {
  document.querySelectorAll(".btn-view").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const student = JSON.parse(this.getAttribute("data-student"));

      // Build the modal content
      document.getElementById("modalBody").innerHTML = `
        <table class="detail-table">
          <tr><td>Full Name</td>    <td>${student.firstName} ${student.lastName}</td></tr>
          <tr><td>Email</td>        <td>${student.email}</td></tr>
          <tr><td>Phone</td>        <td>${student.phone || "—"}</td></tr>
          <tr><td>Address</td>      <td>${student.address || "—"}</td></tr>
          <tr><td>Course</td>       <td>${student.course}</td></tr>
          <tr><td>Year Level</td>   <td>${student.yearLevel}</td></tr>
          <tr><td>Status</td>       <td>${student.status}</td></tr>
          <tr><td>Registered</td>   <td>${student.dateRegistered}</td></tr>
        </table>
      `;

      document.getElementById("viewModal").showModal(); // same showModal() as OJT success dialog
    });
  });
}

// ---- DELETE ----
function attachDeleteEvents() {
  document.querySelectorAll(".btn-delete").forEach(function (btn) {
    btn.addEventListener("click", async function () {
      const id = this.getAttribute("data-id");
      if (!confirm("Are you sure you want to delete this student?")) return;

      const formData = new FormData();
      formData.append("id", id);

      const response = await fetch("api/student_service.php", {
        method: "POST",
        body: formData,
        headers: { apicommand: "delete-student" },
      });

      const data = await response.json();
      if (data.success) {
        loadStudents(); // reload table
        loadStats(); // refresh stat cards too
      } else {
        alert(data.message);
      }
    });
  });
}

// ---- STATUS UPDATE ----
function attachStatusEvents() {
  document.querySelectorAll(".status-select").forEach(function (select) {
    select.addEventListener("change", async function () {
      const id = this.getAttribute("data-id");
      const status = this.value;

      const formData = new FormData();
      formData.append("id", id);
      formData.append("status", status);

      const response = await fetch("api/student_service.php", {
        method: "POST",
        body: formData,
        headers: { apicommand: "update-status" },
      });

      const data = await response.json();
      if (data.success) {
        loadStats(); // refresh stat cards when status changes
      } else {
        alert("Status update failed: " + data.message);
      }
    });
  });
}
