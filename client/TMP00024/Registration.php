<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<?php require_once('config/connection.php') ; ?>   
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Blood Bank</title>
<link href='http://fonts.googleapis.com/css?family=Oswald' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Oswald|Pontano+Sans' rel='stylesheet' type='text/css'>
<link href="css/style.css" rel="stylesheet" type="text/css" />
</head>
<body>

<!-- end of header wrapper -->
<div class="logo-sarch-wrap">
  <div class="logo-search-container">
    <div class="logo">
      <h1>Blood Bank</h1>
    </div>
    <div class="search">
      <div class="search-input">

      </div>
      
    </div>
  </div>
</div>
<!-- end of header wrapper -->
<!-- end of header wrapper -->
<div class="clearing"></div>
<div class="page-wrapper">
  <div class="generic-content">
    <div class="title">
      <h1>Registration Form</h1>
     
    </div>
    <div class="content">
      <form>
        <div class="contact-form">
          <label> <span>User name</span>
          <input type="text" class="input_text" name="name" id="name"/>
          </label>
		   <label> <span>First name</span>
          <input type="text" class="input_text" name="first name" id="first name"/>
          </label>
		   <label> <span>Last name</span>
          <input type="text" class="input_text" name="last name" id="last name"/>
          </label>
          <label> <span>Email Id</span>
          <input type="text" class="input_text" name="email" id="email"/>
          </label>
          <label> <span>Password</span>
          <input type="text" class="input_text" name="password" id="password"/>
          </label>
          <label> <span>Confirm Password</span>
          <input type="text" class="input_text" name="confirm password" id="confirm password"/>
		  </label>
		  <label><span>Gender</span>
		  <input type="radio" class="" name="g" />Male
		  <input type="radio" class="" name="g" />feMale
          </label>
		  <label><span>City</span>
		  <select name="City_Id">
													<?php
															$sql = "select * from city";
															$result=mysqli_query($conn,$sql);
															while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['City_Id'];?>"> <?php echo $row['City_Name'];?>
																
																
															<?php
															}
															
															?>
+															
												</select><br/>
		  <input type="button" class="button" value="Submit Form" />
          
        </div>
      </form>
      <div class="address">
        <div class="panel">
          <div class="title">
           
          </div>
          <div class="content">
            <br />
              
           
          </div>
        </div>
        <div class="panel marginTop">
          <div class="title">
            
          </div>
          <div class="content">
            
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include "footer.php" ?>
