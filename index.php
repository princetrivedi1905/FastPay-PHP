<?php
include 'config.php'; // db connect file

$successMsg = "";
$errorMsg = "";

if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name == '' || $email == '' || $message == '') {
        $errorMsg = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $successMsg = "Message sent successfully!";
        } else {
            $errorMsg = "Something went wrong. Try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FastPay - Smart Payments</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- AOS Animation CSS -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body {
      background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
      color: white;
      overflow-x: hidden;
      scroll-behavior: smooth;
      transition: background 0.3s;
    }

    /* Header */
    header {
      position: fixed; top: 0; left: 0; width: 100%;
      display: flex; justify-content: space-between; align-items: center;
      padding: 18px 60px;
      background: rgba(0,0,0,0.3); backdrop-filter: blur(10px);
      z-index: 1000;
    }
    header h1 { font-size: 28px; font-weight: bold; color: #38bdf8; }
    header nav a {
      margin-left: 30px; text-decoration: none; color: #e2e8f0;
      font-weight: 500; transition: 0.3s;
    }
    header nav a:hover { color: #38bdf8; }

    /* Hero */
    .hero {
      height: 100vh; display: flex; justify-content: center; align-items: center;
      text-align: center; flex-direction: column; padding: 0 20px;
    }
    .hero h2 {
      font-size: 3rem;
      background: linear-gradient(90deg, #38bdf8, #06b6d4, #3b82f6);
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .hero p {
      font-size: 1.2rem; margin: 20px 0; max-width: 600px; line-height: 1.6;
      color: #cbd5e1;
    }
    .btn-group { margin-top: 25px; display: flex; gap: 20px; flex-wrap: wrap; justify-content:center; }
    .btn { padding: 12px 28px; border-radius: 30px; font-weight: bold; border: none; cursor: pointer; }
    .btn-primary { background: linear-gradient(90deg, #06b6d4, #3b82f6); color: white; }
    .btn-outline { background: transparent; border: 2px solid #38bdf8; color: #38bdf8; }

    /* Features */
    .features {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px; padding: 100px 50px;
    }
    .card { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 30px; text-align: center; }
    .card h3 { margin-bottom: 15px; color: #38bdf8; }
    .card p { color: #cbd5e1; }

    /* Contact */
    .contact { padding: 100px 20px; background: #1e293b; text-align: center; }
    .contact h2 { margin-bottom: 15px; font-size: 2.2rem; color: #38bdf8; }
    .contact p { max-width: 680px; margin: 0 auto 40px; color: #cbd5e1; }

    .contact form {
      max-width: 600px; margin: auto; display: flex; flex-direction: column;
      gap: 15px; background: rgba(255,255,255,0.05); padding: 30px;
      border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }
    .contact input, .contact textarea {
      padding: 12px; border-radius: 8px; border: 1px solid #38bdf8;
      font-size: 1rem; color: #0f172a;
    }
    .contact textarea { min-height: 120px; resize: none; }
    .contact button {
      background: linear-gradient(90deg,#06b6d4,#3b82f6);
      color: white; border: none; padding: 10px 18px; border-radius: 8px;
      font-weight: 600; cursor: pointer; font-size: 0.95rem;
      transition: .25s; width: fit-content; margin: auto;
    }
    .contact button:hover { transform: translateY(-2px); opacity:0.9; }

    /* Footer */
    footer { background: #0f172a; text-align: center; color: #94a3b8; }
    footer .bottom { padding: 15px; background: #0a0f1c; font-size: 0.9rem; }

    /* Dashboard Section */
    .dashboard { padding: 100px 20px; }
    .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:20px; }
    .dashboard-card { background: rgba(255,255,255,0.05); border-radius:15px; padding:25px; text-align:center; }
    .dashboard-card h3 { color:#38bdf8; font-size:1.25rem; margin-bottom:10px; }
    .dashboard-card p { color:#cbd5e1; font-size:1rem; }
    .table-container { overflow-x:auto; margin-top:30px; }
    table { width:100%; border-collapse:collapse; background: rgba(255,255,255,0.05); border-radius:10px; }
    th, td { padding:10px 15px; text-align:left; border-bottom:1px solid rgba(255,255,255,0.1); color:#cbd5e1; }
    th { color:#38bdf8; }
  </style>
</head>
<body id="body">

<header>
  <h1>FastPay</h1>
  <nav>
    <a href="#hero">Home</a>
    <a href="#features">Features</a>
    <a href="#dashboard">Dashboard</a>
    <a href="#contact">Contact</a>
  </nav>
</header>

<section class="hero" id="hero">
  <h2>Fast, Secure & Rewarding Payments 🚀</h2>
  <p>Experience next-level payments with FastPay. Instant transfers, rewards, and strong security – all in one place.</p>
  <div class="btn-group">
    <a href="signup.php" class="btn btn-primary">Sign Up</a>
    <a href="login.php" class="btn btn-outline">Login</a>
  </div>
</section>

<section class="features" id="features">
  <div class="card"><h3>⚡ Instant Payments</h3><p>Send & receive money within seconds.</p></div>
  <div class="card"><h3>🎁 Cashback Rewards</h3><p>Earn rewards on every transaction.</p></div>
  <div class="card"><h3>🔒 Secure & Private</h3><p>Advanced encryption keeps you safe.</p></div>
</section>

<!-- Dashboard Section -->
<section class="dashboard" id="dashboard">
  <h2 style="text-align:center; font-size:2rem; color:#38bdf8; margin-bottom:40px;">💳 Your Dashboard</h2>
  <div class="dashboard-grid">
    <div class="dashboard-card" data-aos="fade-up">
      <h3>Balance</h3>
      <p>₹10,000</p>
    </div>
    <div class="dashboard-card" data-aos="fade-up" data-aos-delay="100">
      <h3>Transactions</h3>
      <p>5 Recent</p>
    </div>
    <div class="dashboard-card" data-aos="fade-up" data-aos-delay="200">
      <h3>Rewards</h3>
      <p>₹500</p>
    </div>
  </div>

  <div class="table-container" data-aos="fade-up" data-aos-delay="300">
    <table>
      <thead>
        <tr><th>Date</th><th>Amount</th><th>Type</th><th>Remark</th></tr>
      </thead>
      <tbody>
        <tr><td>2025-08-29</td><td>₹500</td><td>Credit</td><td>Added Money</td></tr>
        <tr><td>2025-08-28</td><td>₹200</td><td>Debit</td><td>Sent to User</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section class="contact" id="contact">
  <h2>📩 Get in Touch</h2>
  <p>Have a question or feedback? Send us a message 🚀</p>

  <form action="" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <button type="submit" name="submit">Send Message</button>

    <?php if($successMsg): ?>
      <p style="color:limegreen; margin-top:12px; font-weight:600;"><?= $successMsg ?></p>
    <?php endif; ?>
    <?php if($errorMsg): ?>
      <p style="color:red; margin-top:12px; font-weight:600;"><?= $errorMsg ?></p>
    <?php endif; ?>
  </form>
</section>

<footer>
  <div class="bottom">© 2025 FastPay. All rights reserved. | Made with 💙 in India</div>
</footer>

<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800 });
</script>
</body>
</html>
