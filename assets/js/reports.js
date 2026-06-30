// Logout — same pattern as before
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

// Chart.js default styling to match dark theme
Chart.defaults.color = "#475569";
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.font.size = 12;

document.addEventListener("DOMContentLoaded", function () {
  loadTimelineChart();
  loadCourseChart();
  loadStatusChart();
});

// ---- TIMELINE CHART (Line) ----
async function loadTimelineChart() {
  const response = await fetch("api/student_service.php", {
    method: "POST",
    headers: { apicommand: "get-registrations-timeline" },
  });
  const data = await response.json();

  if (!data.success) return;

  const labels = data.result.map((row) => row.dateRegistered);
  const counts = data.result.map((row) => parseInt(row.count));

  const ctx = document.getElementById("timelineChart");

  // Gradient fill under the line
  const gradient = ctx.getContext("2d").createLinearGradient(0, 0, 0, 260);
  gradient.addColorStop(0, "rgba(56,189,248,0.3)");
  gradient.addColorStop(1, "rgba(56,189,248,0)");

  new Chart(ctx, {
    type: "line",
    data: {
      labels: labels,
      datasets: [
        {
          label: "Registrations",
          data: counts,
          borderColor: "#38bdf8",
          backgroundColor: gradient,
          borderWidth: 2,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: "#38bdf8",
          pointBorderColor: "#0f172a",
          pointBorderWidth: 2,
          pointRadius: 4,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
      },
      scales: {
        x: {
          grid: { color: "rgba(255,255,255,0.05)" },
          ticks: { color: "#475569" },
        },
        y: {
          beginAtZero: true,
          grid: { color: "rgba(255,255,255,0.05)" },
          ticks: { color: "#475569", stepSize: 1 },
        },
      },
    },
  });
}

// ---- COURSE CHART (Bar) ----
async function loadCourseChart() {
  const response = await fetch("api/student_service.php", {
    method: "POST",
    headers: { apicommand: "get-course-breakdown" },
  });
  const data = await response.json();

  if (!data.success) return;

  const labels = data.result.map((row) => row.course);
  const counts = data.result.map((row) => parseInt(row.count));

  new Chart(document.getElementById("courseChart"), {
    type: "bar",
    data: {
      labels: labels,
      datasets: [
        {
          label: "Students",
          data: counts,
          backgroundColor: "#38bdf8",
          borderRadius: 6,
          maxBarThickness: 40,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { color: "#475569", font: { size: 10 } },
        },
        y: {
          beginAtZero: true,
          grid: { color: "rgba(255,255,255,0.05)" },
          ticks: { color: "#475569", stepSize: 1 },
        },
      },
    },
  });
}

// ---- STATUS CHART (Doughnut) ----
async function loadStatusChart() {
  const response = await fetch("api/student_service.php", {
    method: "POST",
    headers: { apicommand: "get-stats" },
  });
  const data = await response.json();

  if (!data.success) return;

  const stats = data.result;

  new Chart(document.getElementById("statusChart"), {
    type: "doughnut",
    data: {
      labels: ["Enrolled", "Pending", "Rejected"],
      datasets: [
        {
          data: [stats.enrolled || 0, stats.pending || 0, stats.rejected || 0],
          backgroundColor: ["#4ade80", "#fbbf24", "#f87171"],
          borderColor: "#0f172a",
          borderWidth: 3,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: "65%",
      plugins: {
        legend: {
          position: "bottom",
          labels: {
            color: "#94a3b8",
            padding: 16,
            usePointStyle: true,
            pointStyle: "circle",
          },
        },
      },
    },
  });
}
