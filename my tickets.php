<?php
session_start();
include "config.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "driver") { header("Location: login.php"); exit(); }
$driver_id = $_SESSION["user_id"];
$res = $conn->query("SELECT * FROM tickets WHERE driver_id='$driver_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Tickets</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h3>My Support Tickets</h3>
    <table class="table table-striped mt-3">
      <thead class="table-dark"><tr><th>Subject</th><th>Message</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
      <?php
      if ($res->num_rows>0){
        while($r=$res->fetch_assoc()){
          $badge = $r['status']=='Open'? "<span class='badge bg-warning text-dark'>Open</span>" : "<span class='badge bg-success'>Closed</span>";
          echo "<tr><td>{$r['subject']}</td><td>{$r['message']}</td><td>$badge</td><td>{$r['created_at']}</td></tr>";
        }
      } else echo "<tr><td colspan='4' class='text-center'>No tickets.</td></tr>";
      ?>
      </tbody>
    </table>
    <a href="driver_dashboard.php" class="btn btn-secondary">Back</a>
  </div>
</div>
</body>
</html>
