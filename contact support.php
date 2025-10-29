<?php
session_start();
include "config.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "driver") { header("Location: login.php"); exit(); }
$success = "";
if ($_SERVER["REQUEST_METHOD"]=="POST") {
  $driver_id = $_SESSION["user_id"];
  $subject = $conn->real_escape_string($_POST['subject']);
  $message = $conn->real_escape_string($_POST['message']);
  $conn->query("INSERT INTO tickets (driver_id, subject, message) VALUES ('$driver_id','$subject','$message')");
  $success = "Ticket submitted.";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Contact Support</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h3>Contact Support</h3>
    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <form method="post">
      <div class="mb-2"><input name="subject" class="form-control" placeholder="Subject" required></div>
      <div class="mb-2"><textarea name="message" class="form-control" rows="4" placeholder="Message" required></textarea></div>
      <button class="btn btn-primary">Send</button>
      <a href="driver_dashboard.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</div>
</body>
</html>
