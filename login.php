<?php include("db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FastPay - Login</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #141e30, #243b55);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    .glow {
      position: absolute;
      width: 400px;
      height: 400px;
      background: #ff00ff;
      filter: blur(200px);
      border-radius: 50%;
      animation: float 6s ease-in-out infinite;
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

    .form-container {
      position: relative;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.2);
      backdrop-filter: blur(15px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(255,0,255,0.2);
      width: 380px;
      color: #fff;
      text-align: center;
      animation: fadeIn 1.2s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9);}
      to { opacity: 1; transform: scale(1);}
    }

    .form-container h2 {
      margin-bottom: 20px;
      font-size: 28px;
      font-weight: bold;
      color: #ff4dfc;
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
      background: rgba(255,0,255,0.15);
      box-shadow: 0 0 12px #ff4dfc;
    }
    .form-container button {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      background: linear-gradient(90deg, #ff4dfc, #0072ff);
      color: #fff;
      margin-top: 15px;
      transition: 0.3s;
    }
    .form-container button:hover {
      background: linear-gradient(90deg, #0072ff, #ff4dfc);
      box-shadow: 0 0 15px #ff4dfc;
    }
    .form-container p {
      margin-top: 15px;
      font-size: 14px;
    }
    .form-container a {
      color: #ff4dfc;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="glow"></div>
  <div class="glow"></div>
  
  <div class="form-container">
    <h2>Welcome Back 🔑</h2>
    <form action="login_process.php" method="POST">
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <p>Don’t have an account? <a href="signup.php">Sign Up</a></p>
  </div>
</body>
</html>
