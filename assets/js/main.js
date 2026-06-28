const submitBtn = document.getElementById("submitBtn");

document.getElementById("registrationForm")
  .addEventListener("submit", async function (e) {
    e.preventDefault(); // stop normal form submission — same as OJT

    // Get student name for the success message
    const firstName = document.querySelector("input[name='firstName']").value;
    const lastName = document.querySelector("input[name='lastName']").value;
    const fullName = firstName + " " + lastName;

    // Disable button while submitting — same as OJT
    submitBtn.disabled = true;
    submitBtn.textContent = "Submitting...";
    document.getElementById("responseMessage").textContent = "Please wait...";

    const myForm = document.getElementById("registrationForm");
    const formData = new FormData(myForm);

    // This is the same apicommand header pattern your advisor taught you
    const myHeaders = {
      apicommand: "create-student",
    };

    const response = await fetch(myForm.action, {
      method: myForm.method,
      body: formData,
      headers: myHeaders,
    });

    const data = await response.json(); // get the JSON response back

    if (data.success) {
      // Show success dialog — same as OJT
      document.getElementById("responseMessage").textContent = "";
      document.getElementById("success-message").textContent =
        fullName + ", you have been registered successfully!";
      document.getElementById("success-dialog").showModal();

      setTimeout(() => {
        document.getElementById("success-dialog").close();
        myForm.reset(); // clear the form
        window.scrollTo(0, 0);
      }, 4000);
    } else {
      // Show error message
      document.getElementById("responseMessage").textContent = data.message;
    }

    // Re-enable button — same as OJT
    submitBtn.disabled = false;
    submitBtn.textContent = "Submit Registration";
  });
