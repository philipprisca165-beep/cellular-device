<?php
session_start();
include "config.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Payment Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h3>Payment Status Tracker</h3>
    <table class="table table-hover mt-3">
      <thead class="table-dark"><tr><th>Driver</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
      <tbody>
      <?php
      $res = $conn->query("SELECT p.*, u.name FROM payments p JOIN users u ON p.driver_id=u.user_id ORDER BY p.paid_at DESC");
      if ($res->num_rows>0){
        while($r=$res->fetch_assoc()){
          $badge = $r['status']=='Success'? "<span class='badge bg-success'>Success</span>" : ($r['status']=='Failed'? "<span class='badge bg-danger'>Failed</span>" : "<span class='badge bg-warning text-dark'>Pending</span>");
          echo "<tr><td>{$r['name']}</td><td>".number_format($r['amount'],2)."</td><td>{$r['paid_at']}</td><td>$badge</td></tr>";
        }
      } else {
        echo "<tr><td colspan='4' class='text-center'>No payments recorded.</td></tr>";
      }
      ?>
      </tbody>
    </table>
    <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
  </div>
</div>
</body>
</html>
