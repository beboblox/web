<?php
session_start();

$serverName = "192.168.1.69";
$connectionOptions = array(
    "Database" => "CF_SA_GAME",
    "Uid" => "cf",
    "PWD" => "1234"
);

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function logout() {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
?>