document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    const errorElem = document.getElementById("error");
  
    // Check for URL error parameters
    const urlParams = new URLSearchParams(window.location.search);
    const errorParam = urlParams.get("error");
  
    if (errorParam) {
      let message = "";
      if (errorParam === "password_mismatch") {
        message = "Passwords do not match.";
      } else if (errorParam === "username_exists") {
        message = "Username already exists.";
      } else if (errorParam === "registration_failed") {
        message = "Registration failed. Please try again.";
      }
      errorElem.textContent = message;
    }
  
    form.addEventListener("submit", function (e) {
      const username = form.username.value.trim();
      const email = form.email.value.trim();
      const password = form.password.value;
      const confirmPassword = form.confirm_password.value;
  
      let valid = true;
      errorElem.textContent = ""; // Clear old errors
  
      if (username === "" || !/^[a-zA-Z ]+$/.test(username)) {
        errorElem.textContent = "Enter a valid name.";
        valid = false;
      } else if (email === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errorElem.textContent = "Enter a valid email.";
        valid = false;
      } else if (password !== confirmPassword) {
        errorElem.textContent = "Passwords do not match.";
        valid = false;
      }
  
      if (!valid) e.preventDefault();
    });
  
    ["username", "email", "password", "confirm_password"].forEach((id) => {
      document
        .querySelector(input[name='${id}'])
        .addEventListener("input", () => {
          errorElem.textContent = "";
        });
    });
  });