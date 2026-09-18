<?php

session_start();

require_once "classes/Like.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']))
{
    $reviewId = $_GET['id'];

    $like = new Like();

    $like->addLike(
        $_SESSION['user_id'],
        $reviewId
    );
}

header("Location: reviews.php");
exit();