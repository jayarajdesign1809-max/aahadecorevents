<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['username'])) {
    // Redirect to login page
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Aaha Decor Events</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="../assets/kabali/vendors/mdi/css/materialdesignicons.min.css">
    
    <link rel="stylesheet" href="../assets/kabali/css/style.css">
    <!-- End layout styles -->
    <!-- <link rel="shortcut icon" href="public/images/favicon.jpg" /> -->
   
  </head>
  