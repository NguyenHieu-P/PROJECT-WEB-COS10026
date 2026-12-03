<?php
/*
 * logout.php 
 * ----------------------------------------------------------
 * Delete all session variables and destroy the session, then redirect to login.php
 */
session_start();      
$_SESSION = [];       // clear all session variables
session_destroy();    // destroy the session itself
header("Location: login.php");
exit();
