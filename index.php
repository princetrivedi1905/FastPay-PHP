<?php
// Future ma db.php connect kari shakso
// include("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FastPay - Smart Payments</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body {
      background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
      color: white;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* Header / Navbar */
    header {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 60px;
      background: rgba(0,0,0,0.3);
      backdrop-filter: blur(10px);
      z-index: 1000;
    }
    header h1 { font-size: 28px; font-weight: bold; letter-spacing: 1px; color: #38bdf8; }
    header nav a {
      margin-left: 30px;
      text-decoration: none;
      color: #e2e8f0;
      font-weight: 500;
      transition: 0.3s;
    }
    header nav a:hover { color: #38bdf8; }

    /* Hero Section */
    .hero {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      flex-direction: column;
      padding: 0 20px;
    }
    .hero h2 {
      font-size: 3rem;
      background: linear-gradient(90deg, #38bdf8, #06b6d4, #3b82f6);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: fadeInDown 1.5s;
    }
    .hero p {
      font-size: 1.2rem;
      margin: 20px 0;
      max-width: 600px;
      line-height: 1.6;
      color: #cbd5e1;
    }
    .btn-group { margin-top: 25px; display: flex; gap: 20px; }

    .btn {
      padding: 12px 28px;
      border-radius: 30px;
      font-size: 1rem;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: all 0.3s;
    }
    .btn-primary {
      background: linear-gradient(90deg, #06b6d4, #3b82f6);
      color: white;
      box-shadow: 0 4px 12px rgba(0,114,255,0.4);
    }
    .btn-primary:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }
    .btn-outline {
      background: transparent;
      border: 2px solid #38bdf8;
      color: #38bdf8;
    }
    .btn-outline:hover {
      background: #38bdf8;
      color: black;
      transform: translateY(-2px);
    }

    /* Features */
    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      padding: 100px 50px;
    }
    .card {
      background: rgba(255,255,255,0.05);
      border-radius: 20px;
      padding: 30px;
      text-align: center;
      transition: transform 0.3s;
    }
    .card:hover { transform: translateY(-10px); }
    .card h3 { margin-bottom: 15px; color: #38bdf8; }
    .card p { font-size: 0.95rem; color: #cbd5e1; }

    /* Contact Section */
    .contact {
      padding: 100px 20px;
      background: #1e293b;
      text-align: center;
    }
    .contact h2 {
      margin-bottom: 15px;
      font-size: 2.2rem;
      color: #38bdf8;
    }
    .contact p {
      max-width: 680px;
      margin: 0 auto 40px;
      color: #cbd5e1;
      font-size: 1rem;
      line-height: 1.6;
    }
    .contact form {
      max-width: 700px;
      margin: auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }
    .contact input, .contact textarea {
      padding: 14px;
      border-radius: 12px;
      border: none;
      outline: none;
      font-size: 1rem;
      color: #0f172a;
    }
    .contact textarea {
      grid-column: span 2;
      min-height: 140px;
    }
    .contact button {
      grid-column: span 2;
      background: linear-gradient(90deg,#06b6d4,#3b82f6);
      color: white;
      border: none;
      padding: 14px 28px;
      border-radius: 14px;
      font-weight: 700;
      cursor: pointer;
      transition: .25s;
    }
    .contact button:hover { transform: translateY(-2px); opacity:0.9; }

    .social {
      margin-top: 40px; display: flex; justify-content: center; gap: 40px; flex-wrap: wrap;
    }
    .social a {
      text-decoration: none; text-align: center; color: #fff;
    }
    .social img {
      border-radius: 50%; display: block; margin: 0 auto;
      width: 42px; box-shadow: 0 4px 10px rgba(0,0,0,0.4);
    }
    .social span {
      display: block; margin-top: 8px; font-size: 15px; font-weight: 600; letter-spacing:.5px;
    }

    /* Footer */
    footer {
      background: #0f172a;
      text-align: center;
      color: #94a3b8;
    }
    footer .footer-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      padding: 50px;
    }
    footer h2, footer h3 { color: #38bdf8; margin-bottom: 15px; }
    footer ul { list-style: none; padding: 0; }
    footer ul li { margin-bottom: 8px; }
    footer ul li a { text-decoration: none; color: #94a3b8; }
    footer ul li a:hover { color: #38bdf8; }
    footer .bottom {
      text-align: center;
      padding: 15px;
      background: #0a0f1c;
      color: #64748b;
      font-size: 0.9rem;
    }

    @keyframes fadeInDown {
      from { transform: translateY(-40px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <header>
    <h1>FastPay</h1>
    <nav>
      <a href="#hero">Home</a>
      <a href="#features">Features</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero" id="hero">
    <h2>Fast, Secure & Rewarding Payments 🚀</h2>
    <p>Experience next-level payments with FastPay. Instant transfers, exclusive rewards, and strong security – all in one place.</p>
    <div class="btn-group">
      <a href="signup.php" class="btn btn-primary">Sign Up</a>
      <a href="login.php" class="btn btn-outline">Login</a>
    </div>
  </section>

  <!-- Features -->
  <section class="features" id="features">
    <div class="card">
      <h3>⚡ Instant Payments</h3>
      <p>Send & receive money within seconds – anytime, anywhere.</p>
    </div>
    <div class="card">
      <h3>🎁 Cashback Rewards</h3>
      <p>Earn rewards and cashback on every transaction you make.</p>
    </div>
    <div class="card">
      <h3>🔒 Secure & Private</h3>
      <p>Advanced encryption to keep your data and transactions safe.</p>
    </div>
  </section>

  <!-- Contact -->
  <section class="contact" id="contact">
    <h2>📩 Get in Touch</h2>
    <p>Have a question or feedback? Send us a message and we’ll respond as soon as possible 🚀</p>

    <form action="contact_process.php" method="POST">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>

    <!-- Social Icons -->
    <div class="social">
      <a href="https://facebook.com" target="_blank">
        <img src="facebook.png" alt="Facebook">
        <span>Facebook</span>
      </a>
      <a href="https://twitter.com" target="_blank">
        <img src="twitter.png" alt="Twitter">
        <span>Twitter</span>
      </a>
      <a href="https://instagram.com" target="_blank">
        <img src="instragram.png" alt="Instagram">
        <span>Instagram</span>
      </a>
    </div>

    <!-- Contact Info -->
    <div style="margin-top:50px; font-size:1rem; line-height:1.8; color:#cbd5e1;">
      <p>📍 Mahesana, India</p>
      <p>📧 support@fastpay.com</p>
      <p>📞 +91 7861865806</p>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-grid">
      <div>
        <h2>FastPay</h2>
        <p>Smart, Secure & Rewarding Payments 🚀<br>
        Join millions of users who trust FastPay for everyday transactions.</p>
      </div>
      <div>
        <h3>Quick Links</h3>
        <ul>
          <li><a href="#hero">🏠 Home</a></li>
          <li><a href="#features">✨ Features</a></li>
          <li><a href="#contact">📩 Contact</a></li>
        </ul>
      </div>
      <div>
        <h3>Contact Us</h3>
        <p>📍 Mahesana, India</p>
        <p>📧 support@fastpay.com</p>
        <p>📞 +91 7861865806</p>
      </div>
    </div>
    <div class="bottom">
      © 2025 FastPay. All rights reserved. | Made with 💙 in India
    </div>
  </footer>

</body>
</html>
