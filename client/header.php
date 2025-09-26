<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<?php
session_start(); 
error_reporting(E_ALL & ~E_NOTICE); // Hide only notices
ob_start();
?>
<head>
    <meta charset="utf-8">
    <title>Blood Bank</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="Blood Donation - Activism & Campaign HTML5 Template">
    <meta name="author" content="xenioushk">
    <link rel="shortcut icon" href="images/favicon.png" />

    <!-- Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="css/animate.css" rel="stylesheet" type="text/css">
    <link href="css/owl.carousel.css" rel="stylesheet" type="text/css">
    <link href="css/venobox.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="css/styles.css" />
    <style>
    /* Custom styles for header */
    .logo img {
        height: 40px;
    }
    .navbar-nav > li > a {
        font-family: 'Arial', sans-serif;
        font-size: 14px;
        color: white;
        padding: 15px 10px;
    }
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    /* User icon styling */
    
    .user-profile {
    position: relative;
    display: inline-block;
}

.user-icon {
    font-size: 24px; /* Increase icon size */
    color: #333; /* Set icon color */
    cursor: pointer; /* Pointer on hover */
    margin-left: 23px; /* Spacing */
    margin-top: 10px;
}

.user-box {
    position: absolute;
    top: 120%; /* Position dropdown below the icon */
    right: 0; /* Align with the right of the user icon */
    background-color: #ffffff; /* Background color */
    border-radius: 0.5rem; /* Rounded corners */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Shadow effect */
    padding: 2rem; /* Padding inside the box */
    text-align: center; /* Center text */
    width: 200px; /* Width of the dropdown */
    display: none; /* Hidden by default */
    animation: fadeIn 0.2s linear; /* Fade-in animation */
}

.user-profile:hover .user-box {
    display: block; /* Show dropdown on hover */
}

.user-box p {
    font-size: 1.2rem; /* Font size for text */
    color: #666; /* Text color */
    margin-bottom: 1rem; /* Spacing between text */
}

.user-box p span {
    color: #dc3545; /* Color for the span text */
}

.delete-btn {
    margin-top: 0; /* Reset margin for button */
    background-color: #dc3545; /* Red background for logout button */
    color: #ffffff; /* White text color */
    padding: 10px 15px; /* Padding for button */
    border-radius: 5px; /* Rounded corners */
    text-decoration: none; /* Remove underline */
}

.delete-btn:hover {
    background-color: #c82333; /* Darker red on hover */
}

</style>

</head>

<body>
    <!-- HEADER -->
    <header class="main-header clearfix" style="background-color: #d5c0aa; border-radius: 0 0 15px 15px;">
        <div class="top-bar clearfix" style="background-color: #dc3545; padding: 10px 0;">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-sm-12">
                        <div style="display: inline-block; animation: marquee 10s linear infinite;">
                            <p style="font-family: 'Arial', sans-serif; font-size: 18px; color: white; margin: 0;">
                                Welcome to the blood donation center.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            @keyframes marquee {
                0% { transform: translateX(100%); }
                100% { transform: translateX(-100%); }
            }
        </style>

        <section class="header-wrapper navigation-wrapper">
            <div class="navbar navbar-default">
                <div class="container">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="logo" href="index.php"><img alt="" src="images/logo.png"></a>
                    </div>

                    <div class="navbar-collapse collapse">
                        <ul class="nav navbar-nav navbar-right">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="bloodbank.php">Blood Bank</a></li>
                            <li><a href="gallery.php">Gallery</a></li>

                            <?php 
                            if(isset($_SESSION['username']) && isset($_SESSION['user_id'])) {
                                $id = $_SESSION['user_id'];
                            ?>
                                <li><a href="emergency.php">Emergency</a></li>
                                <li><a href="blood_request1.php">Blood Request</a></li>
                                <li><a href="appoinment.php">Appointment</a></li>
                                <li><a href="feedback1.php">Feedback</a></li>
                                
                                <!-- User Profile Icon with Dropdown -->
                                <div class="user-profile">
                                    <div class="user-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
    
                                    <div class="user-box">
                                        <p>Username: <span><?php echo $_SESSION['username'] ?></span></p>
                                       
                                        <a href="logout.php" class="delete-btn">Logout</a>
                                    </div>
                                </div>


                            <?php } else { ?>
                                <li><a href="RegistrationClient.php">Sign Up</a></li>
                                <li><a href="loginclient.php">Login</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </header>

    <!-- Bootstrap and jQuery scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
