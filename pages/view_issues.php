<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit(); }
include("../includes/navbar.php");

$message = "";
if(isset($_GET['return'])){
  $id = $_GET['return'];
  $q = mysqli_prepare($conn,"SELECT * FROM issues WHERE id=?");
  mysqli_stmt_bind_param($q,"i",$id); mysqli_stmt_execute($q);
  $issue = mysqli_fetch_assoc(mysqli_stmt_get_result($q));

  if($issue){
    $rd = date("Y-m-d");
    $fine = 0;
    if(strtotime($rd) > strtotime($issue['due_date'])){
      $days = (strtotime($rd) - strtotime($issue['due_date']))/86400;
      $fine = $days * 10;
    }
    $u = mysqli_prepare($conn,"UPDATE issues SET return_date=?, fine=?, status='returned' WHERE id=?");
    mysqli_stmt_bind_param($u,"sdi",$rd,$fine,$id); mysqli_stmt_execute($u);
    mysqli_query($conn,"UPDATE books SET available_quantity=available_quantity+1 WHERE id=".intval($issue['book_id']));
    $message = "Book Returned Successfully! Fine: Rs. $fine";
  }
}

$result = mysqli_query($conn,
"SELECT issues.id, issues.book_id, students.name AS student_name, books.title AS book_title,
        issues.issue_date, issues.due_date, issues.return_date, issues.fine, issues.status
 FROM issues
 JOIN students ON issues.student_id=students.id
 JOIN books ON issues.book_id=books.id
 ORDER BY issues.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Issued Books</title>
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
  </style>
</head>
<body>
<div class="container my-4">
  <h2 class="page-title text-center mb-4">📋 Issued Books</h2>
  <?php if($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>

  <div class="glass-card">
    <div class="table-responsive">
      <table class="table table-hover align-middle table-modern bg-white mb-0">
        <thead>
          <tr><th>ID</th><th>Student</th><th>Book</th><th>Issue</th><th>Due</th><th>Return</th><th>Fine</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><span class="badge bg-light text-dark">#<?= $row['id'] ?></span></td>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars($row['book_title']) ?></td>
            <td><?= $row['issue_date'] ?></td>
            <td><?= $row['due_date'] ?></td>
            <td><?= $row['return_date'] ? $row['return_date'] : '<span class="text-muted">—</span>' ?></td>
            <td>Rs. <?= $row['fine'] ?></td>
            <td><span class="badge bg-<?= $row['status']=='issued'?'warning':'success' ?>"><?= $row['status'] ?></span></td>
            <td>
              <?php if($row['status']=='issued'): ?>
                <a href="view_issues.php?return=<?= $row['id'] ?>" onclick="return confirm('Return this book?')" class="btn btn-grad btn-sm"><i class="bi bi-arrow-down-circle"></i> Return</a>
              <?php else: ?>
                <span class="text-muted"><i class="bi bi-check-circle text-success"></i> Returned</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>