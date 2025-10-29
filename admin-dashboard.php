<?php
session_start();
include "config.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h2 class="text-success">Admin Dashboard</h2>
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION["name"]) ?></strong></p>

    <div class="d-flex gap-2 mb-3">
      <a class="btn btn-outline-primary" href="manage_drivers.php">Manage Drivers</a>
      <a class="btn btn-outline-primary" href="payment_tracker.php">Payment Tracker</a>
      <a class="btn btn-outline-primary position-relative" href="admin_tickets.php">
        Support Tickets
        <span id="ticketBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
      </a>
      <a class="btn btn-danger ms-auto" href="logout.php">Logout</a>
    </div>

    <p>Use the menu above to manage drivers, view payments, and check tickets.</p>
  </div>
</div>

<!-- toast -->
<div id="toast" onclick="window.location.href='admin_tickets.php'"
     style="position: fixed; bottom: 20px; right: 20px; background:#333; color:#fff; padding:12px 18px; border-radius:8px; display:none; cursor:pointer; z-index:9999;">
  🔔 New Support Ticket Received! (Click to view)
</div>

<!-- audio -->
<audio id="dingSound" src="sounds/ding.mp3" preload="auto"></audio>

<script>
let lastCount = 0;
function updateTicketCount(){
  fetch('ticket_count.php').then(r=>r.json()).then(data=>{
    const badge = document.getElementById('ticketBadge');
    if (data.count > 0) { badge.innerText = data.count; badge.style.display='inline-block'; }
    else { badge.style.display='none'; }
    if (data.count > lastCount) { showToast(); playSound(); }
    lastCount = data.count;
  }).catch(e=>console.error(e));
}
function showToast(){ let t=document.getElementById('toast'); t.style.display='block'; setTimeout(()=>t.style.display='none',3000); }
function playSound(){ let s=document.getElementById('dingSound'); s.play().catch(()=>{}); }
setInterval(updateTicketCount,5000);
updateTicketCount();
</script>
</body>
</html>
