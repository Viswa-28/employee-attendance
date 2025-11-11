<?php 
session_start();
include('./include/header.php');
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: index.php");
    exit();
}

$role = $_SESSION['role'];
echo "<div class='container mt-5'>";
echo "<h1 class='text-center'>Admin Dashboard</h1>";
echo "<p class='text-center'>Welcome, " . htmlspecialchars($role) . "!</p>";
echo "</div>";

?>
