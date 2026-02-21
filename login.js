document.addEventListener("DOMContentLoaded", function () {
    const errorElem = document.getElementById("error");
  
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get("error");
  
    if (error === "invalid") {
      errorElem.textContent = "Invalid username or password.";
    } else if (error === "required") {
      errorElem.textContent = "Login required to continue.";
    }
  
    // Optional: clear error when user starts typing
    ["username", "password"].forEach((id) => {
      document
        .querySelector(input[name='${id}'])
        .addEventListener("input", () => {
          errorElem.textContent = "";
        });
    });
  });