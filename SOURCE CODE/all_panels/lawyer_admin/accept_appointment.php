<?php
include('config.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "UPDATE appointment_slots SET status = 'Accepted' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: appointment.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
