<?php
session_start();
include("../config/db.php");

$error = ""; $success = "";

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // --- Validation ---
    if(strlen($username) < 3){
        $error = "Username must be at least 3 characters.";
    } elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters.";
    } elseif($password !== $confirm){
        $error = "Passwords do not match.";
    } else {

        // --- Check if username already exists (prepared) ---
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username=?");
        mysqli_stmt_bind_param($check, "s", $username);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if(mysqli_stmt_num_rows($check) > 0){
            $error = "Username already taken. Choose another.";
        } else {

            // ✅ Hash the password before storing
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn,
                "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $username, $hashed);

            if(mysqli_stmt_execute($stmt)){
                $success = "Account created successfully! You can now log in.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Register</title>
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
          <span class="brand-icon"><i class="bi bi-shield-lock"></i></span>
          <h3 class="mt-3 mb-1 fw-bold">Admin Registration</h3>
          <p class="text-muted small">Create the first admin account</p>
        </div>

        <?php if($error): ?>
          <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if($success): ?>
          <div class="alert alert-success py-2">
            <?= htmlspecialchars($success) ?>
            <a href="login.php" class="alert-link">Go to Login</a>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" name="username" class="form-control" placeholder="Choose a username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" class="form-control" placeholder="At least 6 characters" required>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label">Confirm Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="confirm" class="form-control" placeholder="Re-enter password" required>
            </div>
          </div>

          <button type="submit" name="register" class="btn btn-grad w-100 py-2">
            <i class="bi bi-person-check"></i> Register
          </button>
        </form>

        <p class="text-center mt-4 mb-0 text-muted small">
          Already have an account?
          <a href="login.php" class="fw-semibold text-decoration-none">Login here</a>
        </p>

      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>