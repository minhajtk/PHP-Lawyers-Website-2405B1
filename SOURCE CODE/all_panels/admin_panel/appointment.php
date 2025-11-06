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

    <link href="css/app.css" rel="stylesheet">
    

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

            <h2>Add New Appointment Slot</h2>
            <form method="POST">
                <label>Date: <input type="date" name="date" required></label><br>
                <label>Time: <input type="time" name="time" required></label><br>
                <label>Duration (minutes): <input type="number" name="duration" required></label><br>
                <label>Lawyer:
                    <select name="lawyer_id" required>
                        <?php
                        include('config.php');
                        $lawyerQuery = "SELECT L_id, L_name FROM lawyers"; // Assuming you have a 'lawyers' table
                        $lawyerResult = mysqli_query($conn, $lawyerQuery);
                        while ($lawyer = mysqli_fetch_assoc($lawyerResult)) {
                            echo "<option value='" . $lawyer['L_id'] . "'>" . $lawyer['L_name'] . "</option>";
                        }
                        ?>
                    </select>
                </label><br>
                <button type="submit" name="add_slot">Add Slot</button>
            </form>

            <h2>Available Appointment Slots</h2>
            <?php
            // Handle form submissions
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Adding a new appointment slot
                if (isset($_POST['add_slot'])) {
                    $date = $_POST['date'];
                    $time = $_POST['time'];
                    $duration = $_POST['duration'];
                    $lawyerId = $_POST['lawyer_id'];

                    $query = "INSERT INTO appointment_slots (date, time, duration, lawyer_id, status) VALUES ('$date', '$time', '$duration', '$lawyerId', 'available')";
                    if (mysqli_query($conn, $query)) {
                        echo "New slot added successfully!<br>";
                    } else {
                        echo "Error adding slot: " . mysqli_error($conn);
                    }
                }

                // Booking an available slot
                if (isset($_POST['slot_id']) && isset($_POST['book_slot'])) {
                    $slotId = $_POST['slot_id'];
                    $query = "UPDATE appointment_slots SET status = 'booked' WHERE id = '$slotId'";
                    if (mysqli_query($conn, $query)) {
                        echo "Appointment booked successfully!<br>";
                    } else {
                        echo "Error booking slot: " . mysqli_error($conn);
                    }
                }

                // Updating appointment status (complete or cancel)
                if (isset($_POST['slot_id']) && isset($_POST['action'])) {
                    $slotId = $_POST['slot_id'];
                    $action = $_POST['action'];

                    if ($action === 'cancel') {
                        $query = "UPDATE appointment_slots SET status = 'canceled' WHERE id = '$slotId'";
                    } elseif ($action === 'complete') {
                        $query = "UPDATE appointment_slots SET status = 'completed' WHERE id = '$slotId'";
                    }

                    if (mysqli_query($conn, $query)) {
                        echo "Appointment status updated successfully!<br>";
                    } else {
                        echo "Error updating status: " . mysqli_error($conn);
                    }
                }
            }

            // Display available slots and booked appointments
            $query = "SELECT * FROM appointment_slots";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($slot = mysqli_fetch_assoc($result)) {
                    echo "Date: " . $slot['date'] . " | Time: " . $slot['time'] . " | Duration: " . $slot['duration'] . " minutes | Status: " . $slot['status'] . "<br>";

                    // Show booking button if slot is available
                    if ($slot['status'] === 'available') {
                        echo "<form method='POST' style='display:inline;'>
                                <input type='hidden' name='slot_id' value='" . $slot['id'] . "'>
                                <button type='submit' name='book_slot' value='book'>Book Appointment</button>
                              </form><br>";
                    }

                    // Show admin options for booked appointments
                    if ($slot['status'] === 'booked') {
                        echo "<form method='POST' style='display:inline;'>
                                <input type='hidden' name='slot_id' value='" . $slot['id'] . "'>
                                <button type='submit' name='action' style='margin-top:0.5rem;' value='complete'>Mark as Completed</button>
                                <button type='submit' name='action' value='cancel'>Cancel Appointment</button>
                              </form><br>";
                    }
                }
            } else {
                echo "No available appointment slots.";
            }

            mysqli_close($conn);
            ?>

            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Your Site Name</a>, All Right Reserved.
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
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
// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'lawyers';

// Create a connection
$conn = mysqli_connect($db_host, $db_username, $db_password, $db_name);

// Handle booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['slot_id'])) {
    $slotId = $_POST['slot_id'];
    $query = "UPDATE appointment_slots SET status = 'booked' WHERE id = $slotId";
    mysqli_query($conn, $query);
    echo "Appointment booked successfully!<br>";
}

// Handle adding a new slot
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_slot'])) {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $duration = $_POST['duration'];
    $lawyerId = $_POST['lawyer_id'];

    $query = "INSERT INTO appointment_slots (date, time, duration, lawyer_id, status) VALUES ('$date', '$time', $duration, '$lawyerId', 'available')";
    mysqli_query($conn, $query);
    echo "New slot added successfully!<br>";
}
?>
