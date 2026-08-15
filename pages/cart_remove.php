<?php
session_start();
include '../db.php';

if (isset($_GET['id'])) {
    $cart_id = mysqli_real_escape_string($conn, $_GET['id']);
    $user_id = $_SESSION['user_id'];

    $sql = "DELETE FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'";
    mysqli_query($conn, $sql);
}
header("Location: cart.php"); 