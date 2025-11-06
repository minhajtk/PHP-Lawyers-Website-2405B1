<?php
include('config.php');

$id = $_GET['id'] ?? null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service_name = $_POST['service_name'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE lawyer_services SET service_name=?, description=?, status=? WHERE id=?");
    $stmt->bind_param("sssi", $service_name, $description, $status, $id);
    
    if ($stmt->execute()) {
        header("Location: service.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    $stmt = $conn->prepare("SELECT * FROM lawyer_services WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Service</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Service: <?php echo htmlspecialchars($service['service_name']); ?></h2>
        <form method="post">
            <div class="mb-3">
                <label>Service Name</label>
                <input type="text" class="form-control" name="service_name" value="<?php echo htmlspecialchars($service['service_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control" name="description" required><?php echo htmlspecialchars($service['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select class="form-control" name="status">
                    <option value="active" <?php if ($service['status'] == 'active') echo 'selected'; ?>>Active</option>
                    <option value="inactive" <?php if ($service['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Service</button>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
