<?php
// return_ajax.php
session_start();
include("../config/db.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){ 
    echo "Session expired! Please login again.";
    exit(); 
}

if(!isset($_POST['book_code']) || empty($_POST['book_code'])){
    echo "❌ No QR Code provided!";
    exit();
}

$bc = $_POST['book_code'];

// Get book by QR code
$b = mysqli_prepare($conn,"SELECT * FROM books WHERE qr_code=?");
mysqli_stmt_bind_param($b,"s",$bc); 
mysqli_stmt_execute($b);
$book = mysqli_fetch_assoc(mysqli_stmt_get_result($b));

if(!$book){ 
    echo "❌ Book Not Found!";
    exit(); 
}

// Check if book is currently issued
$i = mysqli_prepare($conn,"SELECT * FROM issues WHERE book_id=? AND status='issued' LIMIT 1");
mysqli_stmt_bind_param($i,"i",$book['id']); 
mysqli_stmt_execute($i);
$issue = mysqli_fetch_assoc(mysqli_stmt_get_result($i));

if(!$issue){ 
    echo "ℹ️ This Book Is Not Currently Issued!";
    exit(); 
}

// Calculate fine if overdue
$rd = date("Y-m-d");
$fine = 0;
if(strtotime($rd) > strtotime($issue['due_date'])){
    $fine = floor((strtotime($rd) - strtotime($issue['due_date']))/86400) * 10;
}

// Return the book
$u = mysqli_prepare($conn,"UPDATE issues SET return_date=?, returned_by=?, status='returned', fine=? WHERE id=?");
mysqli_stmt_bind_param($u,"ssdi",$rd,$_SESSION['user'],$fine,$issue['id']);

if(mysqli_stmt_execute($u)){
    // Update book availability
    mysqli_query($conn,"UPDATE books SET available_quantity=available_quantity+1 WHERE id=".intval($book['id']));
    
    // Get student details
    $s = mysqli_prepare($conn,"SELECT * FROM students WHERE id=?");
    mysqli_stmt_bind_param($s,"i",$issue['student_id']); 
    mysqli_stmt_execute($s);
    $student = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    
    // Success response
    echo "✅ Book Returned Successfully!\n";
    echo "📚 Book: ".$book['title']."\n";
    echo "👨‍🎓 Student: ".$student['name']."\n";
    echo "📅 Return Date: ".$rd."\n";
    echo "💰 Fine: Rs. ".$fine;
} else {
    echo "❌ Failed to return book. Please try again.";
}
?>