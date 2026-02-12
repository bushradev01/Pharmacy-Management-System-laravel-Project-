<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(180deg, #0b2d57, #061a33);
    }

    .login-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
      padding: 32px;
      border-radius: 20px;
      background: linear-gradient(180deg, #153f73, #0d2a4f);
      box-shadow: 0 20px 50px rgba(0,0,0,0.45);
    }

    h1, p, label {
      color: #ffffff;
      text-align: center;
    }

    p { color: #b8c7da; }

    .form-control {
      background: #0a2240;
      border: none;
      color: #ffffff;
      border-radius: 10px;
    }

    .form-control::placeholder {
      color: #8fa9c9;
    }

    .login-btn {
      background: linear-gradient(90deg, #4da3ff, #4dff88);
      color: #0a2240;
      font-weight: 600;
      border-radius: 12px;
    }

    .back-btn {
      background: transparent;
      color: #cfe0f5;
      border: 1px solid #4da3ff;
      border-radius: 12px;
    }

    .footer-text {
      margin-top: 18px;
      text-align: center;
      font-size: 0.8rem;
      color: #9fb4d1;
    }

    @media (max-width: 480px) {
      .login-wrapper { margin: 16px; }
    }
  </style>
  <script>
function validateAdminLogin() {
    let fullName = document.getElementById("full_name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    let valid = true;

    document.getElementById("fullNameError").innerText = "";
    document.getElementById("emailError").innerText = "";
    document.getElementById("passwordError").innerText = "";

    if (fullName === "") {
        document.getElementById("fullNameError").innerText = "Full name is required";
        valid = false;
    }

    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === "") {
        document.getElementById("emailError").innerText = "Email is required";
        valid = false;
    } else if (!emailRegex.test(email)) {
        document.getElementById("emailError").innerText = "Invalid email format";
        valid = false;
    }

    if (password === "") {
        document.getElementById("passwordError").innerText = "Password is required";
        valid = false;
    }

    return valid;
}
</script>


</head>
<body>

  <!-- Login Card -->
  <div class="login-wrapper">
    <h1>Admin Login</h1>
    <p>Access the administrator dashboard</p>

    <form method="POST"
      action="{{ route('admin.login.submit') }}"
      onsubmit="return validateAdminLogin()">
  @csrf

  <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text"
           name="full_name"
           id="full_name"
           class="form-control"
           placeholder="Enter full name">
    <small class="text-danger" id="fullNameError"></small>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="text"
           name="email"
           id="email"
           class="form-control"
           placeholder="Enter email">
    <small class="text-danger" id="emailError"></small>
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password"
           name="password"
           id="password"
           class="form-control"
           placeholder="Enter password">
    <small class="text-danger" id="passwordError"></small>
  </div>

  <div class="d-grid gap-2">
    <button type="submit" class="btn login-btn">Login</button>

    <button type="button"
            class="btn back-btn"
            onclick="window.location.href='{{ route('panel') }}'">
      ← Back
    </button>
  </div>

  @if(session('error'))
    <p class="text-danger mt-3 text-center">{{ session('error') }}</p>
  @endif
</form>


    <div class="footer-text">© 2025 Admin Panel</div>
  </div>

</body>
</html>
