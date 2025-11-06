<?php
session_start(); // Start the session

// Include database connection
include('config.php');

// Check if the mysqli connection was successful
if (!isset($conn)) {
    die("Database connection variable is not set.");
}

// Function to generate a CSRF token
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Initialize CSRF token
$csrf_token = generateCsrfToken();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the CSRF token is present in the POST data
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    // Sanitize user input
    $L_name = htmlspecialchars(trim($_POST['L_name']));
    $email = htmlspecialchars(trim($_POST['email']));

    // Prepare the SQL statement to check user credentials
    $sql = "SELECT * FROM lawyers WHERE email = ? AND L_name = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters
        $stmt->bind_param("ss", $email, $L_name);
        
        // Execute the statement
        $stmt->execute();
        $stmt->store_result();

        // Check if a matching lawyer was found
        if ($stmt->num_rows > 0) {
            // Set session variable for successful login
            $_SESSION['user_name'] = $L_name;
            $_SESSION['user_email'] = $email; // Optionally store email
            header("Location: http://localhost/lawyer/all_panels/lawyer_admin/index.php"); // Redirect to the lawyer admin panel
            exit();
        } else {
            echo "No lawyer found with that name and email.";
        }

        // Close the statement
        $stmt->close();
    } else {
        error_log("Prepare failed: " . $conn->error);
        echo "There was an error processing your request. Please try again.";
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Lawyer Login</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include('./header.php') ?>
    <div class="container mt-5">
        <h2>Lawyer Login</h2>
        <form action="lawyer_login.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <div class="mb-3">
                <label for="L_name" class="form-label">Name</label>
                <input type="text" class="form-control" id="L_name" name="L_name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</body>
</html>
