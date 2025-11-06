<?php
include('./config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch lawyer details from the database
    $sql = "SELECT * FROM `lawyers` WHERE L_id = '$id'";
    $result = mysqli_query($conn, $sql);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $name = $row['L_name'];
        $spec = $row['L_spec'];
        $img = $row['L_img'];
        $location = $row['L_loct'];
        
        // Display lawyer details
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Lawyer Details</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f4f4f4;
                    margin: 0;
                    padding: 20px;
                }
                .container {
                    max-width: 800px;
                    margin: auto;
                    background: white;
                    padding: 20px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                }
                h1, h2 {
                    color: #333;
                    border-bottom: 2px solid #007bff;
                    padding-bottom: 10px;
                }
                img {
                    max-width: 150px;
                    height: auto;
                    border-radius: 8px;
                    margin-right: 20px;
                }
                .specialization, .location {
                    margin-top: 10px;
                    font-size: 18px;
                    color: #555;
                }
                .appointment-form {
                    margin-top: 20px;
                    padding: 15px;
                    background-color: #f9f9f9;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
                }
                .form-label {
                    font-weight: bold;
                    margin-top: 10px;
                }
                .form-control {
                    border: 1px solid #ccc;
                    border-radius: 5px;
                    padding: 10px;
                    width: 100%;
                    transition: border-color 0.3s;
                }
                .form-control:focus {
                    border-color: #007bff;
                    outline: none;
                }
                .btn {
                    background-color: #007bff;
                    color: white;
                    padding: 10px 15px;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    transition: background-color 0.3s;
                    font-size: 16px;
                }
                .btn:hover {
                    background-color: #0056b3;
                }
                .flex-container {
                    display: flex;
                    align-items: flex-start;
                    margin-bottom: 20px;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <h1>$name</h1>
                <div class='flex-container'>
                    <img src='../all_panels/admin_panel/img/$img' alt='$name'>
                    <div>
                        <p class='specialization'>Specialization: $spec</p>
                        <p class='location'>Location: $location</p>
                    </div>
                </div>
                
                <h2>Book Appointment</h2>
                <form action='bookappointment.php' method='POST' class='appointment-form'>
                    <input type='hidden' name='L_id' value='$id'>
                    <div class='mb-3'>
                        <label for='lawyer_name' class='form-label'>Lawyer Name</label>
                        <input type='text' class='form-control' id='lawyer_name' name='lawyer_name' value='$name' readonly>
                    </div>
                    <div class='mb-3'>
                        <label for='date' class='form-label'>Date</label>
                        <input type='date' class='form-control' id='date' name='date' required>
                    </div>
                    <div class='mb-3'>
                        <label for='time' class='form-label'>Time</label>
                        <input type='time' class='form-control' id='time' name='time' required>
                    </div>
                    <div class='mb-3'>
                        <label for='duration' class='form-label'>Duration (in minutes)</label>
                        <input type='number' class='form-control' id='duration' name='duration' required>
                    </div>
                    <div class='mb-3'>
                        <label for='service' class='form-label'>Service</label>
                        <input type='text' class='form-control' id='service' name='service' value='$spec' readonly>
                    </div>
                    <button type='submit' class='btn'>Book Appointment</button>
                </form>
            </div>
        </body>
        </html>";
    } else {
        echo "Lawyer not found.";
    }
} else {
    echo "No lawyer ID provided.";
}
?>
