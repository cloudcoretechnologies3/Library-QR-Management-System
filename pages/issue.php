<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit(); }
include("../includes/navbar.php");

$msg = ""; $type = "success";
if(isset($_POST['issue_book'])){
  $sid = $_POST['student_id']; $bid = $_POST['book_id'];
  $issue_date = date("Y-m-d"); $due = date("Y-m-d", strtotime("+14 days"));

  $b = mysqli_prepare($conn,"SELECT available_quantity FROM books WHERE id=?");
  mysqli_stmt_bind_param($b,"i",$bid); mysqli_stmt_execute($b);
  $book = mysqli_fetch_assoc(mysqli_stmt_get_result($b));

  if($book && $book['available_quantity'] > 0){
    $c = mysqli_prepare($conn,"SELECT id FROM issues WHERE student_id=? AND book_id=? AND status='issued'");
    mysqli_stmt_bind_param($c,"ii",$sid,$bid); mysqli_stmt_execute($c);
    if(mysqli_num_rows(mysqli_stmt_get_result($c))==0){
      $i = mysqli_prepare($conn,"INSERT INTO issues (student_id,book_id,issue_date,due_date,status) VALUES (?,?,?,?,'issued')");
      mysqli_stmt_bind_param($i,"iiss",$sid,$bid,$issue_date,$due); mysqli_stmt_execute($i);
      mysqli_query($conn,"UPDATE books SET available_quantity=available_quantity-1 WHERE id=".intval($bid));
      $msg="Book Issued Successfully!";
    } else { $msg="Already issued to this student!"; $type="warning"; }
  } else { $msg="Book Not Available!"; $type="danger"; }
}

$students = mysqli_query($conn,"SELECT * FROM students WHERE status='active'");
$books = mysqli_query($conn,"SELECT * FROM books WHERE status='active'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Issue Book</title>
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
      padding:30px;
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
    .form-select, .form-control{
      border-radius:12px;
      border:1px solid #e2e8f0;
    }
    .form-select:focus, .form-control:focus{
      border-color:var(--brand);
      box-shadow:0 0 0 3px rgba(99,102,241,.1);
    }
  </style>
</head>
<body>
<div class="container my-4">
  <h2 class="page-title text-center mb-4">📤 Issue a Book</h2>
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="glass-card">
        <?php if($msg): ?><div class="alert alert-<?= $type ?>"><?= $msg ?></div><?php endif; ?>
        <form method="POST">
          <label class="form-label fw-semibold text-primary"><i class="bi bi-person"></i> Select Student</label>
          <select name="student_id" class="form-select mb-3" required>
            <option value="">Choose Student</option>
            <?php while($s = mysqli_fetch_assoc($students)): ?>
              <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?> (<?= htmlspecialchars($s['roll_no'] ?? '') ?>)</option>
            <?php endwhile; ?>
          </select>
          <label class="form-label fw-semibold text-primary"><i class="bi bi-book"></i> Select Book</label>
          <select name="book_id" class="form-select mb-4" required>
            <option value="">Choose Book</option>
            <?php while($bk = mysqli_fetch_assoc($books)): ?>
              <option value="<?= $bk['id'] ?>"><?= htmlspecialchars($bk['title']) ?> (Available: <?= $bk['available_quantity'] ?>)</option>
            <?php endwhile; ?>
          </select>
          <button name="issue_book" class="btn btn-grad w-100 py-2"><i class="bi bi-arrow-up-circle"></i> Issue Book</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>