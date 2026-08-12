<?php
// includes/navbar.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{ --brand:#6366f1; --brand2:#8b5cf6; }
    .navbar-custom{
      background:linear-gradient(90deg, #2d2b4e 0%, var(--brand) 100%);
      box-shadow:0 4px 20px rgba(99,102,241,.25);
      padding:12px 0;
    }
    .navbar-custom .navbar-brand{
      color:#fff;
      font-weight:700;
      font-size:1.4rem;
    }
    .navbar-custom .navbar-brand i{
      margin-right:10px;
    }
    .navbar-custom .nav-link{
      color:rgba(255,255,255,.85);
      font-weight:500;
      padding:8px 16px;
      border-radius:10px;
      transition:all .2s;
    }
    .navbar-custom .nav-link:hover{
      color:#fff;
      background:rgba(255,255,255,.12);
    }
    .navbar-custom .nav-link.active{
      color:#fff;
      background:rgba(255,255,255,.2);
    }
    .navbar-custom .navbar-text{
      color:rgba(255,255,255,.7);
      font-size:0.9rem;
    }
    .navbar-custom .btn-logout{
      color:#fff;
      border-color:rgba(255,255,255,.3);
      border-radius:10px;
      padding:6px 18px;
      transition:all .2s;
    }
    .navbar-custom .btn-logout:hover{
      background:rgba(255,255,255,.15);
      color:#fff;
    }
    @media (max-width:991px){
      .navbar-custom .nav-link{
        padding:10px 16px;
      }
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php"><i class="bi bi-book-half"></i>Library</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="books.php"><i class="bi bi-book"></i> Books</a></li>
        <li class="nav-item"><a class="nav-link" href="students.php"><i class="bi bi-people"></i> Students</a></li>
        <li class="nav-item"><a class="nav-link" href="issue.php"><i class="bi bi-arrow-up-circle"></i> Issue</a></li>
        <li class="nav-item"><a class="nav-link" href="return.php"><i class="bi bi-arrow-down-circle"></i> Return</a></li>
        <li class="nav-item"><a class="nav-link" href="view_issues.php"><i class="bi bi-list-check"></i> Issues</a></li>
        <li class="nav-item"><a class="nav-link" href="reports.php"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a></li>
        <li class="nav-item"><a class="nav-link" href="issue_scan.php"><i class="bi bi-qr-code"></i> QR Issue</a></li>
        <li class="nav-item"><a class="nav-link" href="return_scan.php"><i class="bi bi-qr-code"></i> QR Return</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <span class="navbar-text"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user']) ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-logout"><i class="bi bi-box-arrow-right"></i></a>
      </div>
    </div>
  </div>
</nav>