<?php
session_start();
include("../config/db.php");

$error = "";

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // ✅ Prepared statement (prevents SQL injection)
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username=?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // ✅ password_verify (passwords stored as hashes)
    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{ --brand:#6366f1; --brand2:#8b5cf6; }
    body{
      min-height:100vh;
      display:flex; align-items:center;
      background:linear-gradient(135deg,#6366f1 0%, #8b5cf6 100%);
    }
    .glass-card{
      background:rgba(255,255,255,.92);
      backdrop-filter:blur(12px);
      border:1px solid rgba(255,255,255,.6);
      border-radius:20px;
      box-shadow:0 12px 40px rgba(0,0,0,.25);
    }
    .btn-grad{
      background:linear-gradient(90deg,var(--brand),var(--brand2));
      color:#fff; border:none;
    }
    .btn-grad:hover{ opacity:.9; color:#fff; }
    .brand-icon{
      width:64px; height:64px; line-height:64px;
      border-radius:50%; font-size:28px; color:#fff;
      background:linear-gradient(90deg,var(--brand),var(--brand2));
      display:inline-block; text-align:center;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-sm-9">
      <div class="glass-card p-4 p-md-5">

        <div class="text-center mb-4">
          <span class="brand-icon"><i class="bi bi-book-half"></i></span>
          <h3 class="mt-3 mb-1 fw-bold">Library Login</h3>
          <p class="text-muted small">Sign in to your account</p>
        </div>

        <?php if($error): ?>
          <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" name="username" class="form-control" placeholder="Enter your username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
          </div>

          <button type="submit" name="login" class="btn btn-grad w-100 py-2">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </button>
        </form>

        <p class="text-center mt-4 mb-0 text-muted small">
          Don't have an account?
          <a href="register.php" class="fw-semibold text-decoration-none">Register here</a>
        </p>

      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>