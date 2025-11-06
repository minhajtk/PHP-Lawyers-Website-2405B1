<?php
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service_name = $_POST['service_name'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO lawyer_services (service_name, description, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $service_name, $description, $status);
    
    if ($stmt->execute()) {
        header("Location: service.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add Service</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Add Legal Service</h2>
        <form method="post">
            <div class="mb-3">
                <label>Service Name</label>
                <input type="text" class="form-control" name="service_name" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control" name="description" required></textarea>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select class="form-control" name="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Service</button>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
