<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Edit Lawyer</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Edit Lawyer</h2>
        <?php
        include('config.php'); // Include the database connection

        // Fetch the lawyer data
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $conn->query("SELECT * FROM lawyers WHERE L_id = $id");
            $lawyer = $result->fetch_assoc();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);
            $location = trim($_POST['location']);
            $specification = trim($_POST['specification']);
            $image = $_FILES['image']['name']; // To handle image upload

            // Validate required fields
            if (empty($name) || empty($description) || empty($location) || empty($specification)) {
                echo "Please fill in all required fields.";
                exit;
            }

            // Handle image upload
            if (!empty($image)) {
                $target_dir = "img/";
                $target_file = $target_dir . basename($image);
                move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
                $stmt = $conn->prepare("UPDATE lawyers SET L_name = ?, L_desc = ?, L_loct = ?, L_spec = ?, L_img = ? WHERE L_id = ?");
                $stmt->bind_param("sssssi", $name, $description, $location, $specification, $image, $id);
            } else {
                // If the image is not updated, do not change the image field
                $stmt = $conn->prepare("UPDATE lawyers SET L_name = ?, L_desc = ?, L_loct = ?, L_spec = ? WHERE L_id = ?");
                $stmt->bind_param("ssssi", $name, $description, $location, $specification, $id);
            }

            if ($stmt->execute()) {
                echo "Lawyer updated successfully.";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        }
        ?>
        <form action="lawyers_details.php?id=<?php echo $lawyer['L_id']; ?>" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($lawyer['L_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" required><?php echo htmlspecialchars($lawyer['L_desc']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($lawyer['L_loct']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="specification" class="form-label">Specification</label>
                <input type="text" class="form-control" id="specification" name="specification" value="<?php echo htmlspecialchars($lawyer['L_spec']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" id="image" name="image">
                <small class="form-text text-muted">Leave blank to keep the current image.</small>
            </div>
            <button type="submit" class="btn btn-primary">Update Lawyer</button>
        </form>
    </div>

    <?php $conn->close(); ?>
</body>
</html>
