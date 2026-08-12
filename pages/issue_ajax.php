<?php
// issue_ajax.php
session_start();
include("../config/db.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){ 
    echo "Session expired! Please login again.";
    exit(); 
}

$bc = $_POST['book'] ?? ''; 
$sc = $_POST['student'] ?? '';

// Validate inputs
if(empty($bc) || empty($sc)){
    echo "Missing QR Code data!";
    exit();
}

// Get book by QR code
$b = mysqli_prepare($conn,"SELECT * FROM books WHERE qr_code=?");
mysqli_stmt_bind_param($b,"s",$bc); 
mysqli_stmt_execute($b);
$book = mysqli_fetch_assoc(mysqli_stmt_get_result($b));

// Get student by QR code
$s = mysqli_prepare($conn,"SELECT * FROM students WHERE qr_code=?");
mysqli_stmt_bind_param($s,"s",$sc); 
mysqli_stmt_execute($s);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

if($book && $student){
    // Check if book is available
    if($book['available_quantity'] > 0){
        // Check if student already has this book issued
        $check = mysqli_prepare($conn,"SELECT id FROM issues WHERE student_id=? AND book_id=? AND status='issued'");
        mysqli_stmt_bind_param($check,"ii",$student['id'],$book['id']);
        mysqli_stmt_execute($check);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($check));
        
        if($existing){
            echo "This student already has this book issued!";
            exit();
        }
        
        // Issue the book
        $issue_date = date("Y-m-d");
        $due_date = date("Y-m-d", strtotime("+14 days"));
        
        $i = mysqli_prepare($conn,"INSERT INTO issues (student_id,book_id,issue_date,due_date,status) VALUES (?,?,?,?,'issued')");
        mysqli_stmt_bind_param($i,"iiss",$student['id'],$book['id'],$issue_date,$due_date);
        
        if(mysqli_stmt_execute($i)){
            // Update book quantity
            mysqli_query($conn,"UPDATE books SET available_quantity=available_quantity-1 WHERE id=".intval($book['id']));
            echo "✅ Book Issued Successfully!\nStudent: ".$student['name']."\nBook: ".$book['title']."\nDue Date: ".$due_date;
        } else {
            echo "❌ Failed to issue book. Please try again.";
        }
    } else {
        echo "❌ Book Not Available! (Available: 0)";
    }
} else {
    if(!$book && !$student){
        echo "❌ Invalid Book and Student QR Codes!";
    } elseif(!$book){
        echo "❌ Invalid Book QR Code!";
    } else {
        echo "❌ Invalid Student QR Code!";
    }
}
?>