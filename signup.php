<?php include("db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FastPay - Sign Up</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }
    /* Neon floating background */
    .glow {
      position: absolute;
      width: 400px;
      height: 400px;
      background: #00c6ff;
      filter: blur(200px);
      border-radius: 50%;
      animation: float 6s ease-in-out infinite, rotate 25s linear infinite;
    }
    .glow:nth-child(2) {
      background: #0072ff;
      animation-delay: 3s;
      right: 10%;
      bottom: 10%;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-40px); }
    }
    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .form-container {
      position: relative;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.2);
      backdrop-filter: blur(15px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(0,255,255,0.2);
      width: 380px;
      color: #fff;
      text-align: center;
      animation: fadeIn 1.2s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9);}
      to { opacity: 1; transform: scale(1);}
    }

    .form-container h1 {
      color: #fff;
      margin-bottom: 10px;
      font-size: 32px;
    }
    .form-container h2 {
      margin-bottom: 20px;
      font-size: 24px;
      font-weight: bold;
      color: #00eaff;
    }
    .form-container input {
      width: 100%;
      padding: 14px;
      margin: 12px 0;
      border: none;
      border-radius: 10px;
      outline: none;
      font-size: 15px;
      background: rgba(255,255,255,0.1);
      color: #fff;
      transition: 0.3s;
    }
    .form-container input:focus {
      background: rgba(0,255,255,0.15);
      box-shadow: 0 0 12px #00eaff;
    }
    .form-container button {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      background: linear-gradient(90deg, #00c6ff, #0072ff);
      color: #fff;
      margin-top: 15px;
      transition: 0.3s;
    }
    .form-container button:hover {
      background: linear-gradient(90deg, #0072ff, #00c6ff);
      box-shadow: 0 0 15px #00eaff;
    }
    .form-container p {
      margin-top: 15px;
      font-size: 14px;
    }
    .form-container a {
      color: #00eaff;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
  <script>
    function validateForm() {
      const pass = document.getElementById("password").value;
      const confirmPass = document.getElementById("confirm_password").value;

      // Password strength check
      const regex = /^(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/;
      if (!regex.test(pass)) {
        alert("Password must be at least 8 characters, include 1 number and 1 special character.");
        return false;
      }
      if (pass !== confirmPass) {
        alert("Passwords do not match!");
        return false;
      }
      return true;
    }
  </script>
</head>
<body>
  <div class="glow"></div>
  <div class="glow"></div>
  
  <div class="form-container">
    <h1>⚡ FastPay</h1>
    <h2>Create Account 🚀</h2>
    <form action="signup_process.php" method="POST" onsubmit="return validateForm();">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" id="password" placeholder="Password" required>
      <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
      <button type="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
