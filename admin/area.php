<?php include "header.php" ?>
<?php require_once('config/connection.php'); ?>

<div class="content" style="font-family: 'Poppins', sans-serif; background-color: #f8f9fa; padding: 30px; border-radius: 15px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="background-color: #ffffff; border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <u><h2 class="title" style="font-weight: 600; color: #34495e;">List Of Area</h2></u>
                    </div>
                    <div class="content table-responsive table-full-width">
                        <div style="text-align: center; margin-bottom: 20px;">
						<button style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;"
 							   onmouseover="this.style.backgroundColor='#2980b9';" 
						       onmouseout="this.style.backgroundColor='#3498db';">
 						   <a href="insertarea.php" style="text-decoration: none; color: white;"> ADD AREA </a>
						</button>

                        </div>
						<table class="table table-hover table-striped" style="border-radius: 10px; overflow: hidden; margin-top: 20px;">
    <thead style="background-color: rgba(0, 128, 0, 0.3); color: white; text-align: center;">
        <tr>
            <th style="width: 10%;">ID</th>
			<th style="width: 30%;">Area</th>
            <th style="width: 30%;">City</th>
            <th style="width: 15%; border-left: 2px solid white;">Delete</th>
            <th style="width: 15%; border-left: 2px solid white;">Edit</th>
        </tr>
    </thead>
    <tbody style="background-color: #f1f2f6;">
        <?php
            $sql = "SELECT a.*, c.City_Name FROM area a 
                    JOIN city c ON a.City_Id = c.City_Id 
                    ORDER BY City_Name ASC";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_array($result)) {
                echo "<tr>";
                echo "<td>" . $row['Area_Id'] . "</td>";
				echo "<td>" . $row['Area_Name'] . "</td>";
                echo "<td>" . $row['City_Name'] . "</td>";
                echo "<td style='border-left: 2px solid #ccc;'><a href=\"deletearea.php?Arid=$row[Area_Id]\">  
                        <img src='trash.png' style='width: 24px; cursor: pointer;'></a></td> 
                <td style='border-left: 2px solid #ccc;'><a href=\"updatearea.php?Arid=$row[Area_Id]\"> 
                        <img height='38px' width='38px' src='edit-icon.png'></a></td>";
                echo "</tr>";
            }
        ?>
    </tbody>
</table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>

<style>
    button:hover {
        background-color: #2980b9;
    }
</style>
