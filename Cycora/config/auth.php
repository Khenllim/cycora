<?php

session_start();


// =========================================
// CHECK IF USER IS LOGGED IN
// =========================================

function requireLogin()
{
    if (!isset($_SESSION["user_id"])) {

        header("Location: login.php");

        exit;

    }
}


// =========================================
// GET CURRENT USER ID
// =========================================

function getUserId()
{
    return $_SESSION["user_id"] ?? null;
}


// =========================================
// GET CURRENT USER NAME
// =========================================

function getUserName()
{
    return $_SESSION["user_name"] ?? null;
}

?>

