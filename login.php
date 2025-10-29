<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);  // changed from email → name
    $password = $_POST["password"];

    // ✅ Look up by name instead of email
    $sql = "SELECT * FROM users WHERE name = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) { die("SQL error: " . $conn->error); }
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // ✅ Verify password
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["role"] = $user["role"];
            $_SESSION["name"] = $user["name"];

            // ✅ Redirect using your real filenames
            if ($user["role"] == "admin") {
                header("Location: ./admin-dashboard.php");
                exit();
            } else {
                header("Location: ./driver-dashboard.php");
                exit();
            }
        } else {
            $error = "❌ Wrong password.";
        }
    } else {
        $error = "⚠️ No account found with that name.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MotorPay - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      height: 100vh;
      background: linear-gradient(to right, rgba(0,86,179,0.25), rgba(0,123,255,0.25)),
                  url('images/nairobi-terminal.jpg') center center/cover no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }
    .card {
      background: rgba(0, 0, 0, 0.7);
      color: white;
      border: none;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }
    .form-control {
      background-color: rgba(255,255,255,0.9);
      border: none;
    }
    .btn-primary {
      background-color: #004aad;
      border: none;
      font-weight: 600;
    }
    .btn-primary:hover {
      background-color: #002f6c;
    }
    a {
      color: #ffd700;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card p-4 shadow">
        <h3 class="text-center mb-3">MotorPay Login</h3>
        <?php if ($error) echo "<div class='alert alert-danger text-center'>$error</div>"; ?>
        <form method="POST" action="">
          <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Enter your first name" required>
          </div>
          <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
          </div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
        <div class="text-center mt-3">
          <small>Don’t have an account? <a href="register.php">Register here</a></small>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
