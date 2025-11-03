function validateLogin() {
  const username = document.getElementById("username").value;
  const password = document.getElementById("password").value;

  if (username === "admin" && password === "1234") {
    window.location.href = "home.html";
    return false;
  } else {
    document.getElementById("error-msg").textContent = "Invalid username or password!";
    return false;
  }
}