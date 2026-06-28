const btnLogin = document.getElementById("btnLogin");

if (btnLogin) {
  btnLogin.addEventListener("click", async function (e) {
    e.preventDefault(); // stop normal form submission — same as OJT

    // Get username and password values — same as OJT
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    // Validate — same as OJT
    if (!username || !password) {
      document.getElementById("loginMessage").textContent =
        "Please enter username and password.";
      return;
    }

    // Disable button while logging in — same as OJT
    btnLogin.disabled = true;
    btnLogin.textContent = "Logging in...";

    // Build FormData — same as OJT
    const formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    // Same apicommand header pattern your advisor taught you
    const myHeaders = {
      apicommand: "login",
    };

    // Same fetch call as OJT
    const response = await fetch("api/users_service.php", {
      method: "POST",
      body: formData,
      headers: myHeaders,
    });

    const data = await response.json();

    if (data.success) {
      // Save logged in user to localStorage — same as OJT
      localStorage.setItem("loggedInUser", JSON.stringify(data.result));

      // Redirect to dashboard — same as OJT
      window.location.href = "dashboard.php";
    } else {
      // Show error message on page instead of alert
      document.getElementById("loginMessage").textContent = data.message;
    }

    // Re-enable button — same as OJT
    btnLogin.disabled = false;
    btnLogin.textContent = "LOGIN";
  });
}
