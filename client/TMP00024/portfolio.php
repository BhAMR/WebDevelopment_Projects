<?php include "header.php";
include "config/connection.php";
 ?>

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

<div class="clearing"></div>
<div class="page-wrapper">
  <div class="portfolio">
    <div class="title">
      <h1>portfolio</h1>

    </div>
	<?php
	$sql  = "select * from gallery";
	$result = mysqli_query($conn,$sql);
	while($rows=mysqli_fetch_assoc($result))
	{
	$image=$rows['G_Name'];
	?>
    <div class="panel marRight30">
      <div class="content"> 
	  <img src="..My Project/images/$image" />
        <p><span>Project Name</span></p>
     </div>
    </div>
	<?php 
	}
	?>
  
    
    
  </div>
</div>

<?php include "footer.php" ?>
