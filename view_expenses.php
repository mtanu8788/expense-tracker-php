<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$category = $_GET['category'] ?? '';
$date = $_GET['date'] ?? '';

$sql = "SELECT * FROM expenses WHERE user_id = $user_id";
if ($category) $sql .= " AND category = '$category'";
if ($date) $sql .= " AND date = '$date'";
$sql .= " ORDER BY date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Expenses</title>
  <link rel="stylesheet" href="assets/css/style.css">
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

    <h2>All Expenses</h2>

    <form method="GET" class="filter-form">
      <label>Category:</label>
      <select name="category">
        <option value="">All</option>
        <option value="Food" <?= $category == 'Food' ? 'selected' : '' ?>>Food</option>
        <option value="Transport" <?= $category == 'Transport' ? 'selected' : '' ?>>Transport</option>
        <option value="Shopping" <?= $category == 'Shopping' ? 'selected' : '' ?>>Shopping</option>
        <option value="Bills" <?= $category == 'Bills' ? 'selected' : '' ?>>Bills</option>
        <option value="Entertainment" <?= $category == 'Entertainment' ? 'selected' : '' ?>>Entertainment</option>
        <option value="Other" <?= $category == 'Other' ? 'selected' : '' ?>>Other</option>
      </select>

      <label>Date:</label>
      <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">

      <button type="submit">Filter</button>
    </form>

    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Category</th>
          <th>Amount</th>
          <th>Note</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td>₹<?= number_format($row['amount'], 2) ?></td>
            <td><?= htmlspecialchars($row['note']) ?></td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4">No expenses found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="action-buttons">
      <a href="export_excel.php" class="btn">Download Excel</a>
    </div>
  </div>

  <script>
    document.getElementById('darkModeSwitch').addEventListener('change', function() {
      document.body.classList.toggle('dark-mode');
    });
  </script>
</body>
</html>
