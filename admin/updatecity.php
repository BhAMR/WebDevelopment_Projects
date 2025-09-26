<html>
<head>
    <title>Update City</title>
</head>
<body>

<?php
require_once("config/connection.php");

if (isset($_GET['cyid'])) {
    $id = $_GET['cyid'];

    $sql = "SELECT * FROM city WHERE City_Id = '".$id."'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["cy_name"])) {
        $cy_name = $_POST["cy_name"];
        
        if ($cy_name != '') {
            $cy_name = mysqli_real_escape_string($conn, $cy_name);
            
            $sql = "UPDATE city SET City_Name='" . $cy_name . "' WHERE City_Id= '" . $id . "'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location: City.php");
            }
        } else {    
            echo "value is null";
        }
    } else {
        echo "value is not set";
    }
}

include("header.php");
?>

<div class="content" style="display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid" style="width: 100%; max-width: 600px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <u><h4 class="title" style="font-weight: 600; color: #34495e;">Update City</h4></u>
                    </div>
                    <div class="content" style="text-align: center;">
                        <form name="update_city" method="POST">
                            <div class="form-group" style="text-align: left;">
                                <label style="font-weight: 600;">City Name </label>
                                <input type="text" name="cy_name" class="form-control" value="<?php echo $row['City_Name']; ?>" required>
                            </div>

                            <div style="margin-bottom: 20px;">
                             <!--   <input type="submit" class="btn btn-info btn-fill" value="UPDATE"> -->
							 <button class="btn btn-danger" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
									Update
							</button>

							<button class="btn btn-danger" style="background-color: red; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                <a href="city.php" style="text-decoration: none; color: white;">Cancel</a>
                            </button>

                            <!--    <a href="City.php" style="text-decoration: none; background-color: #e74c3c; color: white; padding: 10px 15px; border-radius: 5px; margin-left: 10px;">Cancel</a>
                                <a href="adminhome.php" style="text-decoration: none; background-color: #3498db; color: white; padding: 10px 15px; border-radius: 5px; margin-left: 10px;">Go Home</a> -->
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
