<?php
/*
 * manage.php - HR Management Portal
 * ----------------------------------------------------------
 * Only HR users can access this page (must be logged in).
 * Quy ước: form XEM/TÌM/SẮP XẾP gửi bằng GET (chỉ đọc dữ liệu),
 *          form SỬA/XOÁ gửi bằng POST (thay đổi dữ liệu).
 */
 
// Step 1: Check if user is logged in
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
 
// Step 2: Connect to the database
require_once("settings.php");
$conn = @mysqli_connect($host, $user, $pwd, $sql_db); 
if (!$conn) { 
    die("<p>Unable to connect to the database. Please check settings.php.</p>"); 
}
 
// Step 3: Define valid statuses and sortable columns
// 3a. List of valid statuses for EOI
$valid_statuses = ["New", "Current", "Final"]; // Whitelist, not taken directly from user input.
 
// 3b. List of sortable columns for EOI table
//     Column names should NEVER be taken directly from user input and concatenated into SQL,
//     but should be checked against this whitelist.
$sort_columns = [
    "EOInumber"          => "EOI number",
    "JobReferenceNumber" => "Job reference",
    "FirstName"          => "First name",
    "LastName"           => "Last name",
    "State"              => "State",
    "Status"             => "Status"
];
 
// function to escape output for HTML
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}
 
$message = "";   // message to display after an action (update/delete)
