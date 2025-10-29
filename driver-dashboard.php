<?php
session_start();
include "config.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "driver") { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Driver Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h2 class="text-primary">Driver Dashboard</h2>
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION["name"]) ?></strong></p>

    <div class="list-group">
      <a class="list-group-item list-group-item-action" href="driver_payments.php">💰 My Payments</a>
      <a class="list-group-item list-group-item-action" href="contact_support.php">💬 Contact Support</a>
      <a class="list-group-item list-group-item-action text-danger" href="logout.php">🚪 Logout</a>
    </div>
  </div>
</div>
</body>
</html>
