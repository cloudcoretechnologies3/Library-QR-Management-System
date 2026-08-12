<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit(); }
include("../includes/navbar.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Return by QR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://unpkg.com/html5-qrcode"></script>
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
    #reader{
      border-radius:16px;
      overflow:hidden;
      border:3px solid var(--brand);
    }
  </style>
</head>
<body>
<div class="container my-4">
  <h2 class="page-title text-center mb-4">📱 Return Book by QR Scan</h2>
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="glass-card text-center">
        <h5 class="mb-3 text-success"><i class="bi bi-qr-code-scan"></i> Scan Book QR to Return</h5>
        <div id="reader" class="mx-auto" style="max-width:340px"></div>
        <p class="text-muted mt-3 mb-0"><i class="bi bi-info-circle"></i> Point the camera at the book's QR code.</p>
        <div id="returnStatus" class="mt-3"></div>
      </div>
    </div>
  </div>
</div>
<script>
function onScanSuccess(decodedText){
  document.getElementById('returnStatus').innerHTML='<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> Processing…</div>';
  fetch("return_ajax.php",{
    method:"POST",
    headers:{"Content-Type":"application/x-www-form-urlencoded"},
    body:"book_code="+encodeURIComponent(decodedText)
  })
  .then(r=>r.text())
  .then(d=>{ 
    if(d.includes('Successfully')){
      document.getElementById('returnStatus').innerHTML='<div class="alert alert-success"><i class="bi bi-check-circle"></i> '+d.replace(/\n/g,'<br>')+'</div>';
    } else {
      document.getElementById('returnStatus').innerHTML='<div class="alert alert-danger"><i class="bi bi-x-circle"></i> '+d+'</div>';
    }
    setTimeout(()=>{ location.reload(); }, 3000);
  });
}
new Html5QrcodeScanner("reader",{fps:10,qrbox:250}).render(onScanSuccess);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>