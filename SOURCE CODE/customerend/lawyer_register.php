<?php
session_start(); // Start the session
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the file was uploaded
    if (!isset($_FILES['L_img'])) {
        echo "No file was uploaded.";
        exit;
    }

    // Check for any upload errors
    if ($_FILES['L_img']['error'] !== UPLOAD_ERR_OK) {
        echo "File upload error: " . $_FILES['L_img']['error'];
        exit;
    }

    // File upload validation
    $allowedTypes = array('image/jpeg', 'image/png', 'image/gif');
    $maxFileSize = 1024 * 1024; // 1MB

    $L_img_name = $_FILES['L_img']['name'];
    $L_img_tmp_name = $_FILES['L_img']['tmp_name'];
    $L_img_size = $_FILES['L_img']['size'];
    $L_img_type = $_FILES['L_img']['type'];

    // Validate file type and size
    if (!in_array($L_img_type, $allowedTypes)) {
        echo "Invalid file type";
        exit;
    }

    if ($L_img_size > $maxFileSize) {
        echo "File size exceeds the maximum limit";
        exit;
    }

    // Define target directory
    $target = __DIR__ . "/../all_panels/admin_panel/img/";

    // Create a unique file name
    $L_img_name = uniqid() . "_" . basename($L_img_name);

    if (!move_uploaded_file($L_img_tmp_name, $target . $L_img_name)) {
        echo "Failed to upload image";
        exit;
    }

    // Initialize variables
    $L_name = isset($_POST['L_name']) ? trim($_POST['L_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $L_spec = isset($_POST['L_spec']) ? trim($_POST['L_spec']) : '';
    $L_loct = isset($_POST['L_loct']) ? trim($_POST['L_loct']) : '';
    $L_desc = isset($_POST['L_desc']) ? trim($_POST['L_desc']) : '';

    // Validate required fields
    if (empty($L_name) || empty($email) || empty($L_spec) || empty($L_loct) || empty($L_desc)) {
        echo "Please fill in all required fields.";
        exit; // Stop further execution
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO lawyers (L_name, email, L_spec, L_loct, L_desc, L_img) VALUES (?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        echo "Error preparing statement: " . $conn->error;
        exit; // Stop further execution
    }

    $stmt->bind_param("ssssss", $L_name, $email, $L_spec, $L_loct, $L_desc, $L_img_name);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "New lawyer registered successfully"; // Set success message
        header("Location: lawyer_r.php"); // Redirect to the same page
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
