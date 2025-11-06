<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Lawyer</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- <link rel="manifest" href="site.webmanifest"> -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/slicknav.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/lawyer_profile.css">
    <!-- <link rel="stylesheet" href="css/responsive.css"> -->
   
    
</head>

<body>
    <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->

    <?php include('./header.php') ?>
    <!-- header-end -->

    <!-- our_loyers-start  -->
    <div class="our_loyers">
        <div class="container">
                <div class="row">
                        <div class="col-xl-12">
                            <div class="section_title text-center mb-60">
                                <h3>Lawyers</h3><br><br><br>
                                <h3>Criminal Lawyers</h3>
                               
                            </div>
                        </div>
                    </div>
            <div class="row">

            <?php 
include('./config.php');

$sql = "SELECT * FROM `lawyers` WHERE L_spec = 'Criminal Lawyer'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    
    $name = $row['L_name'];
    $spec = $row['L_spec'];
    $img = $row['L_img'];
    $location = $row['L_loct'];
    $id = $row['L_id']; // Assuming 'L_id' is the unique identifier for each lawyer

    echo '<div class="col-xl-4 col-md-6 col-lg-4">
    <div class="single_loyers text-center">
        <div class="thumb">
            <a href="lawyer_details.php?id='.$id.'"><img src="../all_panels/admin_panel/img/'.$img.'" alt=""></a>
        </div>
        <div class="caption">
            <h3><a href="lawyer_details.php?id='.$id.'">'.$name.'</a></h3>
            <span>'.$spec.'</span>
            <p>'.$location.'</p>
        </div>
    </div>
</div>';
}
?>
            
               
                
            </div>
        </div>
    </div>
     <div class="our_loyers">
        <div class="container">
                <div class="row">
                        <div class="col-xl-12">
                            <div class="section_title text-center mb-60">
                            </div>
                        </div>
                    </div>
            
        </div>
    </div>
    <!-- our_loyers-end  -->

    <!-- our_loyers-start  -->
    <div class="our_loyers">
        <div class="container">
                <div class="row">
                        <div class="col-xl-12">
                            <div class="section_title text-center mb-60">
                                
                                <h3>family Lawyers</h3>
                               
                            </div>
                        </div>
                    </div>
            <div class="row">
            <?php 

include('./config.php');

$sql = "SELECT * FROM `lawyers` WHERE L_spec = 'family Lawyer'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    
    $name = $row['L_name'];
    $spec = $row['L_spec'];
    $img = $row['L_img'];
    $location = $row['L_loct'];
    $id = $row['L_id']; // Assuming 'L_id' is the unique identifier for each lawyer

    echo '<div class="col-xl-4 col-md-6 col-lg-4">
    <div class="single_loyers text-center">
        <div class="thumb">
            <a href="lawyer_details.php?id='.$id.'"><img height="220vh" src="../all_panels/admin_panel/img/'.$img.'" alt=""></a>
        </div>
        <div class="caption">
            <h3><a href="lawyer_details.php?id='.$id.'">'.$name.'</a></h3>
            <span>'.$spec.'</span>
            <p>'.$location.'</p>
        </div>
    </div>
</div>';
}
   
    ?>
            </div>
        </div>
    </div>
     <div class="our_loyers">
        <div class="container">
                <div class="row">
                        <div class="col-xl-12">
                            <div class="section_title text-center mb-60">
                            </div>
                        </div>
                    </div>
            <div class="row">
                <div class="col-xl-4 col-md-6 col-lg-4">
                    <div class="single_loyers text-center">
                        <div class="thumb">
                           <a href=""> <img src="img/lawyers/img.4 jpg.jpg" style="height: 17rem; border-radius: 100%;" alt=""></a>
                        </div>
                        <h3>Saleem Nadeem</h3>
                        <span>Family Lawyer</span>
                        <div class="social_links">
                            <ul>
                                <li><a href="#"> <i class="fa fa-facebook"></i> </a></li>
                                <li><a href="#"> <i class="fa fa-twitter"></i> </a></li>
                                <li><a href="#"> <i class="fa fa-instagram"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-lg-4">
                    <div class="single_loyers text-center">
                        <div class="thumb">
                           <a href=""><img src="img/lawyers/img.5 jpg.jfif" style="height: 17rem; border-radius: 100%;" alt=""></a> 
                        </div>
                        <h3>Arshad Nadeem</h3>
                        <span>Family Lawyer</span>
                        <div class="social_links">
                            <ul>
                                <li><a href="#"> <i class="fa fa-facebook"></i> </a></li>
                                <li><a href="#"> <i class="fa fa-twitter"></i> </a></li>
                                <li><a href="#"> <i class="fa fa-instagram"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-lg-4">
                    <div class="single_loyers text-center">
                        <div class="thumb">
                          <a href="">  <img src="img/lawyers/img.6 jpg.jpg" style="height: 17rem; border-radius: 100%;" alt=""></a>
                        </div>
                        <h3>Shahvaiz Arshad</h3>
                        <span>Family Lawyer</span>
                        <div class="social_links">
                            <ul>
                                <li><a href="#"> <i class="fa fa-facebook"></i> </a></li>
                                <li><a href="#"> <i class="fa fa-twitter"></i> </a></li>
                                <li><a href="#"> <i class="fa fa-instagram"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- our_loyers-end  -->

        <!-- our_loyers-start  -->
        <div class="our_loyers">
            <div class="container">
                    <div class="row">
                            <div class="col-xl-12">
                                <div class="section_title text-center mb-60">
                          
                                    <h3>Real State Lawyers</h3>
                                   
                                </div>
                            </div>
                        </div>
                <div class="row">
                <?php 

include('./config.php');

$sql = "SELECT * FROM `lawyers` WHERE L_spec = 'Real-Estate Lawyer'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    
    $name = $row['L_name'];
    $spec = $row['L_spec'];
    $img = $row['L_img'];
    $location = $row['L_loct'];
    $id = $row['L_id']; // Assuming 'L_id' is the unique identifier for each lawyer

    echo '<div class="col-xl-4 col-md-6 col-lg-4">
    <div class="single_loyers text-center">
        <div class="thumb">
            <a href="lawyer_details.php?id='.$id.'"><img height="220vh" src="../all_panels/admin_panel/img/'.$img.'" alt=""></a>
        </div>
        <div class="caption">
            <h3><a href="lawyer_details.php?id='.$id.'">'.$name.'</a></h3>
            <span>'.$spec.'</span>
            <p>'.$location.'</p>
        </div>
    </div>
</div>';
}
   
    ?>
                </div>
            </div>
        </div>
         
        <!-- our_loyers-end  -->


    <!-- footer_start -->
    <footer class="footer">
        <div class="footer_top">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-md-6 col-lg-3">
                        <div class="footer_widget">
                            <h3 class="footer_title">
                                Join With Us
                            </h3>
                            <p class="footer_text doanar"> <a class="first" href="#">Become a Volunteer</a> <br><a
                                    href="#">Become a Donner</a></p>

                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-lg-3">
                        <div class="footer_widget">
                            <h3 class="footer_title">
                                address
                            </h3>
                            <p class="footer_text">200, A-block, Green road, USA <br>
                                +10 367 267 2678 <br>
                                <a class="domain" href="#">contact@nonprofit.com</a>
                            </p>
                            <div class="socail_links">
                                <ul>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-facebook-square"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 col-lg-2">
                        <div class="footer_widget">
                            <h3 class="footer_title">
                                Navigation
                            </h3>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">Rooms</a></li>
                                <li><a href="#">About</a></li>
                                <li><a href="#">News</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-lg-4">
                        <div class="footer_widget">
                            <h3 class="footer_title">
                                Newsletter
                            </h3>
                            <form action="#" class="newsletter_form">
                                <input type="text" placeholder="Enter your mail">
                                <button type="submit">Sign Up</button>
                            </form>
                            <p class="newsletter_text">Subscribe newsletter to get updates</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copy-right_text">
            <div class="container">
                <div class="footer_border"></div>
                <div class="row">
                    <div class="col-xl-12">
                        <p class="copy_right text-center">
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                            Copyright &copy;
                            <script>document.write(new Date().getFullYear());</script> All rights reserved | This
                            template is made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a
                                href="https://colorlib.com" target="_blank">Colorlib</a>
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer_end -->


</body>

</html>
