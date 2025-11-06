<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DASHMIN - Bootstrap Admin Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <link href="css/add.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
       

        <!-- Sidebar Start -->
        <?php include('sidebar.php'); ?>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
               
                
            </nav>
            <!-- Navbar End -->

            <div class="container my-5">
    <h2 class="text-center mb-4">Add Lawyer Profile</h2>
    <div class="alert alert-success" id="success-alert" style="display:none;">Data inserted successfully!</div>
    <div class="alert alert-danger" id="error-alert" style="display:none;">Failed to insert data!</div>
    
    <form method="POST" action="" enctype="multipart/form-data" id="lawyer-form">
        <div class="form-group">
            <label for="lawyerImage">Lawyer's Image</label>
            <input type="file" name='L_img' class="form-control" id="lawyerImage" aria-describedby="emailHelp" accept="image/*">
            <img id="imagePreview" class="preview-img" alt="Image Preview" style="display:none;">
        </div>
        <div class="form-group">
            <label for="lawyerName">Lawyer's Name</label>
            <input type="text" name='L_name' class="form-control" id="lawyerName" placeholder="Enter Name" required>
        </div>

        <div class="form-group">
            <label for="lawyerSpec">Lawyer's Specialization</label>
            <input type="text" name="L_spec" class="form-control" id="lawyerSpec" placeholder="Enter Specialization" required>
        </div>

        <div class="form-group">
            <label for="lawyerDesc">Lawyer's Description</label>
            <textarea name="L_desc" class="form-control" id="lawyerDesc" placeholder="Description" required></textarea>
        </div>
        <div class="form-group">
            <label for="lawyerLocation">Lawyer's Location</label>
            <input type="text" name="L_loc" class="form-control" id="lawyerLocation" placeholder="Enter Location" required>
        </div>

        <div class="form-group">
            <label for="lawyerPassword">Password</label>
            <input type="password" name="L_password" class="form-control" id="lawyerPassword" placeholder="Enter Password" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Lawyer</button>
    </form>
</div>



            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Your Site Name</a>, All Right Reserved.
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                            </br>
                            Distributed By <a class="border-bottom" href="https://themewagon.com" target="_blank">ThemeWagon</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>

<?php

include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // File upload validation
    $allowedTypes = array('image/jpeg', 'image/png', 'image/gif');
    $maxFileSize = 1024 * 1024; // 1MB

    $L_img_name = $_FILES['L_img']['name'];
    $L_img_tmp_name = $_FILES['L_img']['tmp_name'];
    $L_img_size = $_FILES['L_img']['size'];
    $L_img_type = $_FILES['L_img']['type'];

    if (!in_array($L_img_type, $allowedTypes)) {
        echo "Invalid file type";
        exit;
    }

    if ($L_img_size > $maxFileSize) {
        echo "File size exceeds the maximum limit";
        exit;
    }

    $target = "..admin_panel/img/";

    if (!move_uploaded_file($L_img_tmp_name, $target . $L_img_name)) {
        echo "Failed to upload image";
        exit;
    }

    // Sanitize user input
    $L_name = $conn->real_escape_string($_POST['L_name']);
    $L_spec = $conn->real_escape_string($_POST['L_spec']);
    $L_desc = $conn->real_escape_string($_POST['L_desc']);
    $L_loc = $conn->real_escape_string($_POST['L_loc']);
    $L_password = $conn->real_escape_string($_POST['L_password']);

    // Hash the password
    $hashed_password = password_hash($L_password, PASSWORD_DEFAULT);

    // SQL query
    $sql = "INSERT INTO `lawyers`(`L_desc`, `L_loct`, `L_spec`, `L_name`, `L_img`, `password`) 
            VALUES ('$L_desc', '$L_loc', '$L_spec', '$L_name', '$L_img_name', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "Data inserted successfully";
    } else {
        echo "Failed to insert data: " . $conn->error;
    }
}
?>
