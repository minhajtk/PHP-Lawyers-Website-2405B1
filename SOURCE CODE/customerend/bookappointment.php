<?php
include('config.php'); // Add the missing semicolon here

// book_appointment.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $L_id = $_POST['L_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $duration = $_POST['duration'];
    $status = 'Pending'; // Default status

    // Insert appointment into the database
    $sql = "INSERT INTO appointment_slots (date, time, duration, status, L_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $date, $time, $duration, $status, $L_id);

    if ($stmt->execute()) {
        echo "Appointment booked successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
