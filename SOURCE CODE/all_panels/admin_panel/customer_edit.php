<!-- customer_edit.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Edit Customer</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Edit Customer</h2>
        <?php
        include('config.php'); // Include the database connection

        // Fetch the customer data
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $conn->query("SELECT * FROM customers WHERE id = $id");
            $customer = $result->fetch_assoc();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            // Validate required fields
            if (empty($name) || empty($email)) {
                echo "Please fill in all required fields.";
                exit;
            }

            // Prepare the SQL statement
            if (!empty($password)) {
                // Only hash the password if it's not empty
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE customers SET name = ?, email = ?, password = ? WHERE id = ?");
                $stmt->bind_param("sssi", $name, $email, $hashed_password, $id);
            } else {
                // If the password is empty, don't update it
                $stmt = $conn->prepare("UPDATE customers SET name = ?, email = ? WHERE id = ?");
                $stmt->bind_param("ssi", $name, $email, $id);
            }

            if ($stmt->execute()) {
                echo "Customer updated successfully.";
            } else {
 echo "Error: " . $stmt->error;
            }

            $stmt->close();
        }
        ?>
        <form action="customer_edit.php?id=<?php echo $customer['id']; ?>" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Leave blank to keep the same password">
            </div>
            <button type="submit" class="btn btn-primary">Update Customer</button>
        </form>
    </div>

    <?php $conn->close(); ?>
</body>
</html>