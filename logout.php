<?php
// logout.php

session_start();

// Destroy session data
$_SESSION = array();
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;