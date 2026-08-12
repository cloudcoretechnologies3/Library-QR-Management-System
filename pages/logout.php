<?php include("../includes/navbar.php"); ?>
<?php
session_start();
session_destroy();
header("Location: login.php");
?>