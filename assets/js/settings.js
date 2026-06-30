// Logout — same pattern as dashboard.js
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

// Change password form
document
  .getElementById("changePasswordForm")
  .addEventListener("submit", async function (e) {
    e.preventDefault();

    const currentPassword = document.getElementById("currentPassword").value;
    const newPassword = document.getElementById("newPassword").value;
    const confirmPassword = document.getElementById("confirmPassword").value;
    const messageEl = document.getElementById("settingsMessage");
    const btn = document.getElementById("btnUpdatePassword");

    // Check passwords match before sending
    if (newPassword !== confirmPassword) {
      messageEl.textContent = "New passwords do not match.";
      messageEl.className = "error";
      return;
    }

    if (newPassword.length < 4) {
      messageEl.textContent = "New password must be at least 4 characters.";
      messageEl.className = "error";
      return;
    }

    btn.disabled = true;
    btn.textContent = "Updating...";

    const formData = new FormData();
    formData.append("currentPassword", currentPassword);
    formData.append("newPassword", newPassword);

    const response = await fetch("api/users_service.php", {
      method: "POST",
      body: formData,
      headers: { apicommand: "change-password" },
    });

    const data = await response.json();

    if (data.success) {
      messageEl.textContent = data.message;
      messageEl.className = "success";
      document.getElementById("changePasswordForm").reset();
    } else {
      messageEl.textContent = data.message;
      messageEl.className = "error";
    }

    btn.disabled = false;
    btn.textContent = "Update Password";
  });
