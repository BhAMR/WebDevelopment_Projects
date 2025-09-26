<?php
 error_reporting(E_ALL & ~E_NOTICE); // Hide only notices

	session_start();
	if(isset($_SESSION['adminname']) && isset($_SESSION['user_id']))
	{
		$user=$_SESSION['adminname'];
		$id=$_SESSION['user_id'];
	}
	else
	{
		session_destroy();
		header("Location:index.php");
	}
?>

<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<link rel="icon" type="image/png" href="assets/img/favicon.ico">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

	<title>Admin Panel</title>

	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-w`idth" />


    <!-- Bootstrap core CSS     -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Animation library for notifications   -->
    <link href="assets/css/animate.min.css" rel="stylesheet"/>

    <!--  Light Bootstrap Table core CSS    -->
    <link href="assets/css/light-bootstrap-dashboard.css?v=1.4.0" rel="stylesheet"/>


    <!--  CSS for Demo Purpose, don't include it in your project     -->
    <link href="assets/css/demo.css" rel="stylesheet" />


    <!--     Fonts and icons     -->
    <link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300' rel='stylesheet' type='text/css'>
    <link href="assets/css/pe-icon-7-stroke.css" rel="stylesheet" />
</head>
<div class="wrapper">
    <div class="sidebar" data-color="purple" data-image="assets/img/sidebar-5.jpg">

    <!--   you can change the color of the sidebar using: data-color="blue | azure | green | orange | red | purple" -->


    	<div class="sidebar-wrapper">
            <div class="logo">
             <!--   <a href="http://www.creative-tim.com" class="simple-text"> -->
             <a href="#" class="simple-text">
                    Hospital
                </a>
            <!--
                <li>
                    <a href="adminhome.php">
                        <i class="pe-7s-user"></i>
                        <p>Admin Home Page</p>
                    </a>
                </li> -->
            </div>

            <ul class="nav">
				
				   <li>
                    <a href="user_name.php">
                        <i class="pe-7s-note2"></i>
                        <p>User</p>
                    </a>
                </li>
				<li>
                    <a href="area.php">
                        <i class="pe-7s-note2"></i>
                        <p>Area</p>
                    </a>
                </li>
				<li>
                    <a href="city.php">
                        <i class="pe-7s-note2"></i>
                        <p>City</p>
                    </a>
                </li>
				<li>
                    <a href="role.php">
                        <i class="pe-7s-note2"></i>
                        <p>Role</p>
                    </a>
                </li>
				<!-- <li>
                    <a href="Group.php">
                        <i class="pe-7s-note2"></i>
                        <p>Blood Group</p>
                    </a>
                </li> -->
				<li>
                    <a href="bloodbank.php">
                        <i class="pe-7s-note2"></i>
                        <p>BRANCH</p>
                    </a>
                </li>
				<li>
                    <a href="bloodrequest.php">
                        <i class="pe-7s-note2"></i>
                        <p>Blood Request</p>
                    </a>
                </li>
				<!--<li>
                    <a href="blooddonate.php">
                        <i class="pe-7s-note2"></i>
                        <p>Blood donate</p>
                    </a>
                </li>
				<li>
                    <a href="van.php">
                        <i class="pe-7s-note2"></i>
                        <p>Van Details</p>
                    </a>
                </li>
				<li>
                    <a href="camp.php">
                        <i class="pe-7s-note2"></i>
                        <p>Camp Details</p>
                    </a>
                </li>-->
				<li>
                    <a href="emergency.php">
                        <i class="pe-7s-note2"></i>
                        <p>Emergency</p>
                    </a>
                </li>
				<li>
                    <a href="feedback.php">
                        <i class="pe-7s-note2"></i>
                        <p>Feedback</p>
                    </a>
                </li>
				<li>
                    <a href="blood_bank_user.php">
                        <i class="pe-7s-note2"></i>
                        <p>Mangae User</p>
                    </a>
                </li>

                <li>
                    <a href="appoinment.php">
                        <i class="pe-7s-note2"></i>
                        <p>Appoinment</p>
                    </a>
                </li>
				
            </ul>
    	</div>
    </div>

<div class="main-panel">
		<nav class="navbar navbar-default navbar-fixed">
            <div class="container-fluid">
                <div class="navbar-header">
            <!--    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navigation-example-2">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
-->
              <!--  <a class="navbar-brand" href="#">Table List</a> -->
                </div>
                <div class="collapse navbar-collapse">
                  <!--  <ul class="nav navbar-nav navbar-left">
                        <li>
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-dashboard"></i>
								<p class="hidden-lg hidden-md">Dashboard</p>
                            </a>
                        </li>
                       
                        <li>
                           <a href="#">
                                <i class="fa fa-search"></i>
								<p class="hidden-lg hidden-md">Search</p>
                            </a>
                        </li>
                    </ul> -->

                    <ul class="nav navbar-nav navbar-right">
                       
                        <li class="dropdown">
                            <!--  <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <p>
										Admin
										<b class="caret"></b>
									</p>

                              </a>
                              <ul class="dropdown-menu">
                                <li><a href="#">Action</a></li>
                                <li><a href="#">Another action</a></li>
                               
                              </ul>
                        </li>
                        <li> -->
                            <a href="logout.php">
                                <p>Log out</p>
							</a>
                        </li>
						<li class="separator hidden-lg hidden-md"></li>
                    </ul>
                </div>
            </div>
        </nav>    

       