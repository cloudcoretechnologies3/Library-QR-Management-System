<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit(); }
include("../includes/navbar.php");

$q1 = mysqli_query($conn,"SELECT issues.*, students.name, books.title FROM issues JOIN students ON students.id=issues.student_id JOIN books ON books.id=issues.book_id WHERE issues.status='issued'");
$q2 = mysqli_query($conn,"SELECT issues.*, students.name, books.title FROM issues JOIN students ON students.id=issues.student_id JOIN books ON books.id=issues.book_id WHERE issues.status='issued' AND due_date < CURDATE()");
$q3 = mysqli_query($conn,"SELECT issues.*, students.name, books.title FROM issues JOIN students ON students.id=issues.student_id JOIN books ON books.id=issues.book_id ORDER BY issues.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{ --brand:#6366f1; --brand2:#8b5cf6; }
    body{ background:#f0f2ff; }
    .glass-card{
      background:rgba(255,255,255,.92);
      backdrop-filter:blur(12px);
      border:1px solid rgba(255,255,255,.6);
      border-radius:20px;
      box-shadow:0 8px 32px rgba(99,102,241,.12);
      padding:20px;
    }
    .btn-grad{
      background:linear-gradient(90deg,var(--brand),var(--brand2));
      color:#fff; border:none;
    }
    .btn-grad:hover{ opacity:.9; color:#fff; }
    .page-title{
      color:#2d2b4e;
      font-weight:700;
      position:relative;
      padding-bottom:12px;
    }
    .page-title:after{
      content:'';
      position:absolute;
      bottom:0;
      left:50%;
      transform:translateX(-50%);
      width:60px;
      height:4px;
      background:linear-gradient(90deg,var(--brand),var(--brand2));
      border-radius:4px;
    }
    .table-modern{
      border-radius:16px;
      overflow:hidden;
    }
    .table-modern thead{
      background:linear-gradient(90deg,var(--brand),var(--brand2));
      color:#fff;
    }
    .table-modern thead th{
      border:none;
      font-weight:600;
      text-transform:uppercase;
      font-size:0.8rem;
      letter-spacing:0.5px;
    }
    .table-modern tbody tr:hover{
      background:rgba(99,102,241,.05);
    }
    .section-title{
      color:#2d2b4e;
      font-weight:600;
      border-left:4px solid var(--brand);
      padding-left:15px;
    }
  </style>
</head>
<body>
<div class="container my-4">
  <h2 class="page-title text-center mb-4">📊 Reports Module</h2>

  <div class="glass-card mb-4">
    <h5 class="section-title text-primary mb-3"><i class="bi bi-book"></i> Currently Issued Books</h5>
    <div class="table-responsive">
      <table class="table table-striped table-modern bg-white mb-0">
        <thead><tr><th>ID</th><th>Student</th><th>Book</th><th>Issue Date</th><th>Due Date</th></tr></thead>
        <tbody>
        <?php while($r = mysqli_fetch_assoc($q1)): ?>
          <tr><td><span class="badge bg-light text-dark">#<?= $r['id'] ?></span></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['title']) ?></td><td><?= $r['issue_date'] ?></td><td><?= $r['due_date'] ?></td></tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="glass-card mb-4">
    <h5 class="section-title text-danger mb-3"><i class="bi bi-exclamation-triangle"></i> Overdue Books</h5>
    <div class="table-responsive">
      <table class="table table-striped table-modern bg-white mb-0">
        <thead><tr><th>ID</th><th>Student</th><th>Book</th><th>Due Date</th><th>Days Late</th></tr></thead>
        <tbody>
        <?php while($r = mysqli_fetch_assoc($q2)):
          $days = floor((strtotime(date("Y-m-d")) - strtotime($r['due_date']))/86400); ?>
          <tr><td><span class="badge bg-light text-dark">#<?= $r['id'] ?></span></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['title']) ?></td><td><?= $r['due_date'] ?></td><td><span class="badge bg-danger"><?= $days ?> days</span></td></tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="glass-card">
    <h5 class="section-title text-secondary mb-3"><i class="bi bi-clock-history"></i> Student Borrowing History</h5>
    <div class="table-responsive">
      <table class="table table-striped table-modern bg-white mb-0">
        <thead><tr><th>Student</th><th>Book</th><th>Issue Date</th><th>Return Date</th><th>Status</th></tr></thead>
        <tbody>
        <?php while($r = mysqli_fetch_assoc($q3)): ?>
          <tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['title']) ?></td><td><?= $r['issue_date'] ?></td><td><?= $r['return_date'] ?: '-' ?></td>
          <td><span class="badge bg-<?= $r['status']=='issued'?'warning':'success' ?>"><?= $r['status'] ?></span></td></tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>