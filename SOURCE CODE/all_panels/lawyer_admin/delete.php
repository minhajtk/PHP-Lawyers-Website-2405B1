<?php
include('config.php');
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM `lawyers` WHERE L_id = '$id'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header('Location:http://localhost:80/lawyer/admin_panel/lawyers_details.php');
    }
}
