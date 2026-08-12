<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit(); }
include("../includes/navbar.php");

$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : "";
$like = "%$category%";

function one($conn,$sql,$param=null){
  if($param!==null){
    $s=mysqli_prepare($conn,$sql); mysqli_stmt_bind_param($s,"s",$param);
    mysqli_stmt_execute($s); return mysqli_fetch_assoc(mysqli_stmt_get_result($s));
  }
  return mysqli_fetch_assoc(mysqli_query($conn,$sql));
}

$total_books     = $category ? one($conn,"SELECT COUNT(*) total FROM books WHERE category LIKE ?",$like) : one($conn,"SELECT COUNT(*) total FROM books");
$available_books = $category ? one($conn,"SELECT SUM(available_quantity) total FROM books WHERE category LIKE ?",$like) : one($conn,"SELECT SUM(available_quantity) total FROM books");
$total_students  = one($conn,"SELECT COUNT(*) total FROM students");
$total_issued    = one($conn,"SELECT COUNT(*) total FROM issues WHERE status='issued'");
$total_returned  = one($conn,"SELECT COUNT(*) total FROM issues WHERE status='returned'");
$total_overdue   = one($conn,"SELECT COUNT(*) total FROM issues WHERE status='issued' AND due_date < CURDATE()");
$recent = mysqli_query($conn,"SELECT issues.*, students.name, books.title FROM issues JOIN students ON students.id=issues.student_id JOIN books ON books.id=issues.book_id ORDER BY issues.id DESC LIMIT 5");

$cards = [
  ["Total Books",$total_books['total'] ?? 0,"primary","bi-book"],
  ["Available",$available_books['total'] ?? 0,"success","bi-check-circle"],
  ["Students",$total_students['total'] ?? 0,"info","bi-people"],
  ["Issued",$total_issued['total'] ?? 0,"warning","bi-arrow-up-circle"],
  ["Returned",$total_returned['total'] ?? 0,"secondary","bi-arrow-down-circle"],
  ["Overdue",$total_overdue['total'] ?? 0,"danger","bi-exclamation-triangle"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Dashboard</title>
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
    .stat-card{
      transition:transform .2s, box-shadow .2s;
      cursor:default;
    }
    .stat-card:hover{
      transform:translateY(-5px);
      box-shadow:0 12px 40px rgba(99,102,241,.15);
    }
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
  <h1 class="page-title text-center mb-4">📊 Library Dashboard</h1>

  <form method="GET" class="row justify-content-center mb-4">
    <div class="col-md-4 col-8">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="category" class="form-control" placeholder="Search Category (e.g. CS)" value="<?= htmlspecialchars($category) ?>">
        <button class="btn btn-grad">Search</button>
      </div>
    </div>
  </form>

  <div class="row g-3">
    <?php foreach($cards as $c): ?>
    <div class="col-6 col-md-4 col-lg-2">
      <div class="glass-card stat-card text-center">
        <div class="card-body p-3">
          <i class="bi <?= $c[3] ?> fs-2 text-<?= $c[2] ?>"></i>
          <h6 class="mt-2 text-muted small"><?= $c[0] ?></h6>
          <h3 class="fw-bold text-<?= $c[2] ?> mb-0"><?= $c[1] ?></h3>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="glass-card mt-5">
    <h5 class="mb-3 text-primary"><i class="bi bi-clock-history"></i> Recent Transactions</h5>
    <div class="table-responsive">
      <table class="table table-hover align-middle table-modern bg-white mb-0">
        <thead>
          <tr><th>ID</th><th>Student</th><th>Book</th><th>Issue Date</th><th>Due Date</th><th>Status</th></tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($recent)): ?>
          <tr>
            <td><span class="badge bg-light text-dark">#<?= $row['id'] ?></span></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= $row['issue_date'] ?></td>
            <td><?= $row['due_date'] ?></td>
            <td><span class="badge bg-<?= $row['status']=='issued'?'warning':'success' ?>"><?= $row['status'] ?></span></td>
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