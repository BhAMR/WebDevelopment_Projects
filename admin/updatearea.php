<html>
<head>
    <title>Update Area</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background-color: #f8f9fa;">

<?php
require_once("config/connection.php");

if (isset($_GET['Arid'])) {
    $id = $_GET['Arid'];
    $sql = "SELECT * FROM area WHERE Area_Id = '".$id."'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["ar_name"])) {
        $Area_name = $_POST["ar_name"];
        
        if ($Area_name != '') {
            $Area_name = mysqli_real_escape_string($conn, $Area_name);
            $sql = "UPDATE area SET Area_Name='".$Area_name."' WHERE Area_Id= '".$id."'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location:area.php");
            }
        } else {    
            echo "Value is null";
        }
    } else {
        echo "Value is not set";
    }
}

include("header.php");
?>

<div class="content" style="display: flex; justify-content: center; align-items: center; height: 100vh;">
    <div class="container-fluid" style="width: 100%; max-width: 600px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <h4 class="title" style="font-weight: 600; color: #34495e;">Update Area</h4>
                    </div>
                    <div class="content">
                        <form name="blood bank" method="POST" style="text-align: center;">
                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 100px;">Area Name:</label>
                                <input type="text" name="ar_name" class="form-control" value="<?php echo $row['Area_Name']; ?>" required style="flex: 1;">
                            </div>

                            <div style="text-align: center;">
                               <!-- <input type="submit" class="btn btn-info btn-fill" value="UPDATE" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; margin-right: 10px; transition: background-color 0.5s;"> -->
								<button class="btn btn-danger" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
									Update
							</button>
                                <button class="btn btn-danger" style="background-color: red; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    <a href="area.php" style="text-decoration: none; color: white;">Cancel</a>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
