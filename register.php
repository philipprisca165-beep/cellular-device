<?php
session_start();
include "config.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php"); exit();
}
$success = $error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $role = $_POST["role"];
    // check exists
    $chk = $conn->prepare("SELECT user_id FROM users WHERE email=?");
    $chk->bind_param("s",$email); $chk->execute(); $res = $chk->get_result();
    if ($res->num_rows>0) { $error = "Email already exists."; }
    else {
        $stmt = $conn->prepare("INSERT INTO users (name,email,phone,password,role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss",$name,$email,$phone,$password,$role);
        if ($stmt->execute()) $success = "User created.";
        else $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h3>Register New User</h3>
    <?php if ($success) echo "<div class='alert alert-success'>$success</div>";
          if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
      <div class="mb-2"><input name="name" class="form-control" placeholder="Full name" required></div>
      <div class="mb-2"><input name="email" class="form-control" placeholder="Email" required></div>
      <div class="mb-2"><input name="phone" class="form-control" placeholder="Phone (2547xxxxxxxx)"></div>
      <div class="mb-2"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
      <div class="mb-2">
        <select name="role" class="form-select" required>
          <option value="driver">Driver</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <button class="btn btn-success">Create</button>
      <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</div>
</body>
</html>
