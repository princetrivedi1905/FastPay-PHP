z<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);



session_start();
include 'config.php'; // Database connection

$user_id = 1; // Temporary: login system add thay tyare $_SESSION['user_id'] use kariyu

$successMsg = "";
$errorMsg = "";
$addMoneyMsg = "";

// Contact Form Logic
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

// Add Money Logic
if(isset($_POST['add_money'])){
    $amount = floatval($_POST['amount']);
    if($amount > 0){
        // Update wallet
        $wallet = $conn->query("SELECT balance FROM wallet WHERE user_id='$user_id'")->fetch_assoc();
        $newBalance = $wallet['balance'] + $amount;

        // Insert transaction
        $reward = $amount * 0.05; // 5% reward cashback
        $totalAdded = $amount + $reward;

        $conn->query("UPDATE wallet SET balance='$newBalance'+$reward WHERE user_id='$user_id'");
        $conn->query("INSERT INTO transactions (user_id, amount, type, remark) VALUES ('$user_id', '$amount', 'Credit', 'Added Money')");
        if($reward>0){
            $conn->query("INSERT INTO transactions (user_id, amount, type, remark) VALUES ('$user_id', '$reward', 'Reward', 'Cashback Reward')");
        }

        $addMoneyMsg = "₹$amount added successfully! Reward ₹$reward applied.";
    } else {
        $addMoneyMsg = "Enter a valid amount.";
    }
}

// Fetch wallet balance
$wallet = $conn->query("SELECT balance FROM wallet WHERE user_id='$user_id'")->fetch_assoc();
$balance = $wallet['balance'];

// Fetch transactions
$transactions = $conn->query("SELECT * FROM transactions WHERE user_id='$user_id' ORDER BY id DESC LIMIT 10");
?>
html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FastPay - Smart Payments</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }

:root {
  --bg-color: #f8fafc;
  --text-color: #0f172a;
  --primary-color: #3b82f6;
  --card-bg: rgba(255,255,255,0.05);
  --form-bg: rgba(255,255,255,0.05);
}

[data-theme="dark"] {
  --bg-color: #0f172a;
  --text-color: #e2e8f0;
  --primary-color: #38bdf8;
  --card-bg: rgba(255,255,255,0.05);
  --form-bg: rgba(255,255,255,0.05);
}

body {
  background-color: var(--bg-color);
  color: var(--text-color);
  scroll-behavior:smooth;
  transition: background 0.3s, color 0.3s;
}

/* Header */
header {
  position:fixed; top:0; left:0; width:100%;
  display:flex; justify-content:space-between; align-items:center;
  padding:18px 40px; background:rgba(0,0,0,0.3); backdrop-filter:blur(10px);
  z-index:1000;
}
header h1 { font-size:28px; font-weight:bold; color:var(--primary-color); }
header nav { display:flex; gap:20px; }
header nav a { text-decoration:none; color:var(--text-color); font-weight:500; transition:0.3s; }
header nav a:hover { color:var(--primary-color); }
header .nav-right { display:flex; align-items:center; gap:15px; }

/* Hamburger */
.hamburger { display:none; flex-direction:column; cursor:pointer; gap:5px; }
.hamburger span { width:25px; height:3px; background:var(--text-color); border-radius:2px; transition:0.3s; }
.hamburger.active span:nth-child(1){ transform:rotate(45deg) translate(5px,5px);}
.hamburger.active span:nth-child(2){ opacity:0;}
.hamburger.active span:nth-child(3){ transform:rotate(-45deg) translate(5px,-5px);}

/* Mobile Nav */
.mobile-nav {
  position:fixed; top:0; left:0; width:100%; height:100vh;
  background:var(--bg-color); display:flex; flex-direction:column; align-items:center; justify-content:center;
  gap:25px; transition:opacity 0.3s ease, transform 0.3s ease;
  z-index:999;
}
.mobile-nav a { color:var(--text-color); font-weight:600; font-size:1.4rem; text-decoration:none; transition:color 0.3s; }
.mobile-nav a:hover { color:var(--primary-color); }
.mobile-nav.hidden { opacity:0; pointer-events:none; transform:translateY(-20px); }
.mobile-nav.show { opacity:1; pointer-events:auto; transform:translateY(0); }

/* Hero */
.hero { height:100vh; display:flex; justify-content:center; align-items:center; text-align:center; flex-direction:column; padding:0 20px; }
.hero h2 { font-size:3rem; background:linear-gradient(90deg,var(--primary-color),#06b6d4,#3b82f6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
.hero p { font-size:1.2rem; margin:20px 0; max-width:600px; line-height:1.6; color:var(--text-color); }
.btn-group { margin-top:25px; display:flex; gap:20px; flex-wrap:wrap; justify-content:center; }
.btn { padding:12px 28px; border-radius:30px; font-weight:bold; border:none; cursor:pointer; }
.btn-primary { background:linear-gradient(90deg,#06b6d4,#3b82f6); color:white; }
.btn-outline { background:transparent; border:2px solid var(--primary-color); color:var(--primary-color); }

/* Features */
.features { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:25px; padding:100px 50px; }
.card { background:var(--card-bg); border-radius:20px; padding:30px; text-align:center; }
.card h3 { margin-bottom:15px; color:var(--primary-color); }
.card p { color:var(--text-color); }

/* Dashboard */
.dashboard { padding:100px 20px; }
.dashboard-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; }
.dashboard-card { background:var(--card-bg); border-radius:15px; padding:25px; text-align:center; }
.dashboard-card h3 { color:var(--primary-color); font-size:1.25rem; margin-bottom:10px; }
.dashboard-card p { color:var(--text-color); font-size:1rem; }
.table-container { overflow-x:auto; margin-top:30px; }
table { width:100%; border-collapse:collapse; background:var(--card-bg); border-radius:10px; }
th,td { padding:10px 15px; text-align:left; border-bottom:1px solid rgba(255,255,255,0.1); color:var(--text-color); }
th { color:var(--primary-color); }

/* Contact */
.contact { padding:100px 20px; text-align:center; }
.contact h2 { margin-bottom:15px; font-size:2.2rem; color:var(--primary-color); }
.contact p { max-width:680px; margin:0 auto 40px; color:var(--text-color); }
.contact form { max-width:600px; margin:auto; display:flex; flex-direction:column; gap:15px; background:var(--form-bg); padding:30px; border-radius:15px; box-shadow:0 4px 20px rgba(0,0,0,0.4);}
.contact input,.contact textarea { padding:12px; border-radius:8px; border:1px solid var(--primary-color); font-size:1rem; color:var(--text-color);}
.contact textarea { min-height:120px; resize:none;}
.contact button { background:linear-gradient(90deg,#06b6d4,#3b82f6); color:white; border:none; padding:10px 18px; border-radius:8px; font-weight:600; cursor:pointer; font-size:0.95rem; transition:.25s; width:fit-content; margin:auto;}
.contact button:hover { transform:translateY(-2px); opacity:0.9; }

/* Footer */
footer { background:var(--bg-color); text-align:center; color:var(--text-color); }
footer .bottom { padding:15px; background:#0a0f1c; font-size:0.9rem; }

/* Theme Toggle Slider */
.theme-switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 26px;
  margin-left: 15px;
}
.theme-switch input {
  opacity: 0;
  width: 0;
  height: 0;
}
.slider {
  position: absolute;
  cursor: pointer;
  top:0; left:0; right:0; bottom:0;
  background-color: #ccc;
  transition: .4s;
  border-radius: 34px;
}
.slider:before {
  position: absolute;
  content: "";
  height: 20px;
  width: 20px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}
input:checked + .slider {
  background-color: #38bdf8;
}
input:checked + .slider:before {
  transform: translateX(24px);
}

@media(max-width:768px){
  header nav { display:none; }
  .hamburger { display:flex; }
}
</style>
</head>
<body id="body">

<header>
  <h1>FastPay</h1>
  <div class="nav-right">
    <nav>
      <a href="#hero">Home</a>
      <a href="#features">Features</a>
      <a href="#dashboard">Dashboard</a>
      <a href="#contact">Contact</a>
    </nav>
    <!-- Modern slider toggle -->
    <label class="theme-switch">
      <input type="checkbox" id="theme-toggle-checkbox">
      <span class="slider"></span>
    </label>
    <div class="hamburger" id="hamburger">
      <span></span><span></span><span></span>
    </div>
  </div>
</header>

<div class="mobile-nav hidden" id="mobileNav">
  <a href="#hero">Home</a>
  <a href="#features">Features</a>
  <a href="#dashboard">Dashboard</a>
  <a href="#contact">Contact</a>
</div>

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

<section class="dashboard" id="dashboard">
  <h2 style="text-align:center; font-size:2rem; color:var(--primary-color); margin-bottom:40px;">💳 Your Dashboard</h2>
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
      <thead><tr><th>Date</th><th>Amount</th><th>Type</th><th>Remark</th></tr></thead>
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
    <?php if($successMsg): ?><p style="color:limegreen; margin-top:12px; font-weight:600;"><?= $successMsg ?></p><?php endif; ?>
    <?php if($errorMsg): ?><p style="color:red; margin-top:12px; font-weight:600;"><?= $errorMsg ?></p><?php endif; ?>
  </form>
</section>

<footer>
  <div class="bottom">© 2025 FastPay. All rights reserved. | Made with 💙 in India</div>
</footer>

<div class="chart-container" style="width:100%; max-width:700px; margin:auto;">
    <canvas id="walletChart"></canvas>
</div>


<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ duration:800 });

// Hamburger toggle
const hamburger=document.getElementById("hamburger");
const mobileNav=document.getElementById("mobileNav");
hamburger.addEventListener("click",()=>{
  hamburger.classList.toggle("active");
  mobileNav.classList.toggle("show");
  mobileNav.classList.toggle("hidden");
  document.body.style.overflow = mobileNav.classList.contains("show") ? "hidden" : "auto";
});

// Theme slider toggle
const checkbox = document.getElementById('theme-toggle-checkbox');
const savedTheme = localStorage.getItem('theme') || 'light';
document.documentElement.setAttribute('data-theme', savedTheme);
checkbox.checked = savedTheme === 'dark';

checkbox.addEventListener('change', () => {
  if(checkbox.checked){
    document.documentElement.setAttribute('data-theme','dark');
    localStorage.setItem('theme','dark');
  } else {
    document.documentElement.setAttribute('data-theme','light');
    localStorage.setItem('theme','light');
  }
});
</script>

</body>
</html>
