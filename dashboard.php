<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FastPay Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

  <!-- Navbar -->
  <nav class="bg-indigo-600 p-4 flex justify-between items-center text-white shadow">
    <h1 class="text-xl font-bold">⚡ FastPay</h1>
    <a href="logout.php" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600">Logout</a>
  </nav>

  <div class="flex">
    <!-- Sidebar -->
    <aside class="w-60 bg-white shadow-md h-screen p-5">
      <ul class="space-y-3">
        <li><a href="#" class="block py-2 px-3 rounded hover:bg-indigo-100">🏠 Dashboard</a></li>
        <li><a href="#" class="block py-2 px-3 rounded hover:bg-indigo-100">💳 Transactions</a></li>
        <li><a href="#" class="block py-2 px-3 rounded hover:bg-indigo-100">➕ Add Money</a></li>
        <li><a href="#" class="block py-2 px-3 rounded hover:bg-indigo-100">📩 Send Money</a></li>
        <li><a href="#" class="block py-2 px-3 rounded hover:bg-indigo-100">⚙ Settings</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
      <h2 class="text-2xl font-bold mb-6">Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white shadow rounded p-5">
          <p class="text-gray-500">Wallet Balance</p>
          <h3 class="text-2xl font-bold text-green-600">₹12,540</h3>
        </div>
        <div class="bg-white shadow rounded p-5">
          <p class="text-gray-500">Transactions</p>
          <h3 class="text-2xl font-bold text-blue-600">256</h3>
        </div>
        <div class="bg-white shadow rounded p-5">
          <p class="text-gray-500">Rewards</p>
          <h3 class="text-2xl font-bold text-yellow-500">₹1,200</h3>
        </div>
      </div>

      <!-- Transaction History -->
      <div class="bg-white shadow rounded p-5">
        <h3 class="text-lg font-semibold mb-4">Recent Transactions</h3>
        <table class="w-full text-left border">
          <thead>
            <tr class="bg-gray-200 text-gray-700">
              <th class="p-3">Date</th>
              <th class="p-3">Description</th>
              <th class="p-3">Amount</th>
              <th class="p-3">Type</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="p-3">2025-08-14</td>
              <td class="p-3">Added money</td>
              <td class="p-3 text-green-600">+ ₹500</td>
              <td class="p-3">Credit</td>
            </tr>
            <tr class="bg-gray-50">
              <td class="p-3">2025-08-15</td>
              <td class="p-3">Sent to Janak Bhai</td>
              <td class="p-3 text-red-600">- ₹300</td>
              <td class="p-3">Debit</td>
            </tr>
            <tr>
              <td class="p-3">2025-08-16</td>
              <td class="p-3">Cashback Reward</td>
              <td class="p-3 text-green-600">+ ₹50</td>
              <td class="p-3">Credit</td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>
</html>
