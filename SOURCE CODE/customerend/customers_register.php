<?php
session_start(); // Start the session
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Initialize variables
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // Validate required fields
    if (empty($name) || empty($email) || empty($password)) {
        echo "Please fill in all required fields.";
        exit; // Stop further execution
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO customers (name, email, password) VALUES (?, ?, ?)");

    if ($stmt === false) {
        echo "Error preparing statement: " . $conn->error;
        exit; // Stop further execution
    }

    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "New user registered successfully"; // Set success message
        header("Location: customers.php"); // Redirect to the same page
        exit; // Stop further execution
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!-- Display success message if it exists -->
<?php if (isset($_SESSION['success_message'])) { ?>
    <div class="alert alert-success"><?= $_SESSION['success_message'] ?></div>
    <?php unset($_SESSION['success_message']); // Clear the message after displaying ?>
<?php } ?>