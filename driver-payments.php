<?php
session_start();
include "config.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "driver") { header("Location: login.php"); exit(); }
$driver_id = $_SESSION["user_id"];
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Payments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h3>My Payment History</h3>
    <p>Welcome, <?= htmlspecialchars($_SESSION["name"]) ?></p>

    <table class="table table-striped mt-3">
      <thead class="table-dark">
        <tr><th>Amount (KES)</th><th>Date</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php
        $stmt = $conn->prepare("SELECT amount,paid_at,status FROM payments WHERE driver_id=? ORDER BY paid_at DESC");
        $stmt->bind_param("i",$driver_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows>0){
          while($r=$res->fetch_assoc()){
            $badge = $r['status']=='Success'? "<span class='badge bg-success'>Success</span>" : ($r['status']=='Failed'? "<span class='badge bg-danger'>Failed</span>" : "<span class='badge bg-warning text-dark'>Pending</span>");
            echo "<tr><td>".number_format($r['amount'],2)."</td><td>{$r['paid_at']}</td><td>$badge</td></tr>";
          }
        } else {
          echo "<tr><td colspan='3' class='text-center'>No payments found.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <a href="driver_dashboard.php" class="btn btn-secondary">Back</a>
  </div>
</div>
</body>
</html>
