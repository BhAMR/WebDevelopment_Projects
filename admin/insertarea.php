<?php require_once("config/connection.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["Area_Name"]) && isset($_POST["City_Id"])) {
        $Area_Name = $_POST["Area_Name"];
        $City_Id = $_POST["City_Id"];

        if ($Area_Name != '' && $City_Id != '') {
            $Area_Name = mysqli_real_escape_string($conn, $Area_Name);
            $City_Id = mysqli_real_escape_string($conn, $City_Id);
            $sql = "INSERT INTO area (Area_Name, City_Id) VALUES ('$Area_Name', '$City_Id')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location:area.php");
            }
        }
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
                        <u><h4 class="title" style="font-weight: 600; color: #34495e;">Add Area</h4></u>
                    </div>
                    <div class="content" style="text-align: center;">
                        <form name="blood bank" method="POST">
                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start;">
                                <label style="margin-right: 10px; width: 100px;">Area Name:</label>
                                <input type="text" class="form-control" name="Area_Name" placeholder="Name" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start;">
                                <label style="margin-right: 10px; width: 100px;">City Name:</label>
                                <select name="City_Id" class="form-control" required style="flex: 1;">
                                    <option value="">Select City</option>
                                    <?php
                                        $sql = "SELECT * FROM city";
                                        $result = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($result)) {
                                    ?>
                                        <option value="<?php echo $row['City_Id']; ?>"><?php echo $row['City_Name']; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>

                            <div style="margin-bottom: 20px;">
								<button class="btn btn-success" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    Insert
								</button>

                                <button class="btn btn-danger" style="background-color: red; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    <a href="area.php" style="text-decoration: none; color: white;">Cancel</a>
                                </button>

								<!--<button style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    <a href="adminhome.php" style="text-decoration: none; color: white;">Go Home</a>
                                </button> -->
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>

<style>
    button:hover {
        background-color: #2980b9;
    }
</style>
