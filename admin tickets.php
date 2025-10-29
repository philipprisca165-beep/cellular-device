<?php
session_start();
include "config.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") { header("Location: login.php"); exit(); }

if (isset($_GET['close'])) {
  $id = intval($_GET['close']);
  $conn->query("UPDATE tickets SET status='Closed' WHERE ticket_id=$id");
  header("Location: admin_tickets.php");
  exit();
}

$res = $conn->query("SELECT t.*, u.name FROM tickets t JOIN users u ON t.driver_id=u.user_id ORDER BY t.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Support Tickets</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h3>Support Tickets</h3>
    <table class="table table-hover mt-3">
      <thead class="table-dark"><tr><th>Driver</th><th>Subject</th><th>Message</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
      <?php
      if ($res->num_rows>0){
        while($r=$res->fetch_assoc()){
          $badge = $r['status']=='Open'? "<span class='badge bg-warning text-dark'>Open</span>" : "<span class='badge bg-success'>Closed</span>";
          $action = $r['status']=='Open'? "<a class='btn btn-sm btn-danger' href='admin_tickets.php?close={$r['ticket_id']}'>Close</a>" : "—";
          echo "<tr><td>{$r['name']}</td><td>{$r['subject']}</td><td>{$r['message']}</td><td>$badge</td><td>{$r['created_at']}</td><td>$action</td></tr>";
        }
      } else echo "<tr><td colspan='6' class='text-center'>No tickets.</td></tr>";
      ?>
      </tbody>
    </table>
    <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
  </div>
</div>
</body>
</html>
