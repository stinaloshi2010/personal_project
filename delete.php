<?php
include 'db.php';
session_start();

// Protect page: only logged-in users
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']); // sanitize input
    $sql = "DELETE FROM recipes WHERE id=$id";
    if($conn->query($sql)){
        // Redirect to Add Recipe page after deletion
        header("Location: add.php");
        exit;
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    // If no ID, just go to Add Recipe page
    header("Location: add.php");
    exit;
}
?>