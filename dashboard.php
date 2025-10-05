<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';

// Fetch summary data
$total = $conn->query("SELECT SUM(amount) AS total FROM expenses WHERE user_id = $user_id")->fetch_assoc()['total'] ?? 0;
$top = $conn->query("SELECT category, COUNT(*) AS count FROM expenses WHERE user_id = $user_id GROUP BY category ORDER BY count DESC LIMIT 1")->fetch_assoc()['category'] ?? 'N/A';
$last = $conn->query("SELECT date FROM expenses WHERE user_id = $user_id ORDER BY date DESC LIMIT 1")->fetch_assoc()['date'] ?? 'N/A';

// Fetch recent activity
$recent = $conn->query("SELECT category, amount, date, note FROM expenses WHERE user_id = $user_id ORDER BY date DESC LIMIT 1")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <div class="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="add_expense.php">Add Expense</a>
    <a href="view_expenses.php">View Expenses</a>
    <a href="auth/logout.php">Logout</a>
  </div>

  <div class="main-content">
    <div class="dark-toggle">
      <label for="darkModeSwitch">Enable Dark Mode</label>
      <input type="checkbox" id="darkModeSwitch">
    </div>

    <div class="welcome-card">
      <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>
      <p>Here's a quick summary of your expenses.</p>
    </div>

    <div class="summary-grid">
      <div class="summary-box">
        <h3>Total Expenses</h3>
        <p>₹<?= number_format($total, 2) ?></p>
      </div>
      <div class="summary-box">
        <h3>Most Used Category</h3>
        <p><?= htmlspecialchars($top) ?></p>
      </div>
      <div class="summary-box">
        <h3>Last Expense Date</h3>
        <p><?= htmlspecialchars($last) ?></p>
      </div>
    </div>

    <div class="chart-container">
      <h3>Monthly Expense Chart</h3>
      <canvas id="expenseChart"></canvas>
    </div>

    <script>
      const ctx = document.getElementById('expenseChart').getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['September'],
          datasets: [{
            label: 'Expenses (₹)',
            data: [<?= $total ?>],
            backgroundColor: '#007BFF'
          }]
        },
        options: {
          responsive: true,
          scales: {
            y: { beginAtZero: true }
          }
        }
      });

      document.getElementById('darkModeSwitch').addEventListener('change', function() {
        document.body.classList.toggle('dark-mode');
      });
    </script>

    <h3>Recent Activity</h3>
    <ul class="activity-feed">
      <li>
        <strong><?= htmlspecialchars($recent['category'] ?? 'N/A') ?> — ₹<?= number_format($recent['amount'] ?? 0, 2) ?> on <?= htmlspecialchars($recent['date'] ?? 'N/A') ?></strong><br>
        <em><?= htmlspecialchars($recent['note'] ?? '') ?></em>
      </li>
    </ul>

    <div class="action-buttons">
      <a href="add_expense.php" class="btn">Add Expense</a>
      <a href="view_expenses.php" class="btn">View Expenses</a>
      <a href="export_excel.php" class="btn">Download Excel</a>
    </div>
  </div>
</body>
</html>
