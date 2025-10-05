<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $note = $_POST['note'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO expenses (user_id, category, amount, date, note) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdss", $user_id, $category, $amount, $date, $note);
    $stmt->execute();

    $_SESSION['expense_added'] = true;
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Expense</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script>
    // Prevent future dates
    window.onload = function() {
      const dateInput = document.querySelector('input[name="date"]');
      dateInput.max = new Date().toISOString().split("T")[0];
    };
  </script>
</head>
<body>
  <div class="form-container">
    <h2>Add Expense</h2>
    <form method="POST">
      <label>Category</label>
      <select name="category" required>
        <option value="">-- Select Category --</option>
        <option value="Food">Food</option>
        <option value="Transport">Transport</option>
        <option value="Shopping">Shopping</option>
        <option value="Bills">Bills</option>
        <option value="Entertainment">Entertainment</option>
        <option value="Other">Other</option>
      </select>

      <label>Amount</label>
      <input type="number" name="amount" step="0.01" min="0" required>

      <label>Date</label>
      <input type="date" name="date" required>

      <label>Note</label>
      <textarea name="note" placeholder="Optional note..."></textarea>

      <button type="submit">Add Expense</button>
    </form>
  </div>
</body>
</html>
