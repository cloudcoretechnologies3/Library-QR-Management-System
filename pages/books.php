<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit(); }
include("../includes/navbar.php");

if(isset($_POST['add_book'])){
  $qr = "BOOK_".time();
  $stmt = mysqli_prepare($conn,
    "INSERT INTO books (title,author,category,quantity,available_quantity,shelf,status,qr_code)
     VALUES (?,?,?,?,?,?,'active',?)");
  mysqli_stmt_bind_param($stmt,"sssiiss",
    $_POST['title'],$_POST['author'],$_POST['category'],
    $_POST['quantity'],$_POST['quantity'],$_POST['shelf'],$qr);
  mysqli_stmt_execute($stmt);
  header("Location: books.php"); exit();
}

if(isset($_GET['delete'])){
  $stmt = mysqli_prepare($conn,"DELETE FROM books WHERE id=?");
  mysqli_stmt_bind_param($stmt,"i",$_GET['delete']);
  mysqli_stmt_execute($stmt);
  header("Location: books.php"); exit();
}

$search = $_GET['search'] ?? "";
$like = "%$search%";
$stmt = mysqli_prepare($conn,
  "SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR category LIKE ? OR shelf LIKE ?");
mysqli_stmt_bind_param($stmt,"ssss",$like,$like,$like,$like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Books</title>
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
  <h2 class="page-title text-center mb-4">📚 Manage Books</h2>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="glass-card">
        <h5 class="mb-3 text-primary"><i class="bi bi-plus-circle"></i> Add New Book</h5>
        <form method="POST">
          <input class="form-control mb-2" name="title" placeholder="Title" required>
          <input class="form-control mb-2" name="author" placeholder="Author" required>
          <input class="form-control mb-2" name="category" placeholder="Category" required>
          <input class="form-control mb-2" type="number" name="quantity" placeholder="Quantity" required>
          <input class="form-control mb-3" name="shelf" placeholder="Shelf Number" required>
          <button name="add_book" class="btn btn-grad w-100"><i class="bi bi-plus-circle"></i> Add Book</button>
        </form>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="glass-card">
        <form method="GET" class="d-flex gap-2 mb-3">
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input class="form-control" name="search" placeholder="Search by title, author, category, shelf" value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-grad">Search</button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle table-modern bg-white mb-0">
            <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Qty</th><th>Shelf</th><th>QR</th><th>Action</th></tr></thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><span class="badge bg-light text-dark">#<?= $row['id'] ?></span></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['author']) ?></td>
                <td><span class="badge bg-info"><?= htmlspecialchars($row['category']) ?></span></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= htmlspecialchars($row['shelf']) ?></td>
                <td><img width="50" src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($row['qr_code']) ?>"></td>
                <td><a href="books.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this book?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a></td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>