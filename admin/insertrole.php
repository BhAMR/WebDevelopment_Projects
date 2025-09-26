<?php require_once("config/connection.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["Role_Name"])) {
        $Role_Name = $_POST["Role_Name"];
        
        if ($Role_Name != '') {
            $Role_Name = mysqli_real_escape_string($conn, $Role_Name);
            
            $sql = "INSERT INTO role (Role_Name) VALUES('" . $Role_Name . "')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location:role.php");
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
                        <u><h4 class="title" style="font-weight: 600; color: #34495e;">Add Role</h4></u>
                    </div>
                    <div class="content" style="text-align: center;">
                        <form name="blood bank" method="POST">
                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start;">
                                <label style="margin-right: 10px; width: 100px;">Role Name:</label>
                                <input type="text" class="form-control" name="Role_Name" placeholder="Name" required style="flex: 1;">
                            </div>

                            <div style="margin-bottom: 20px; text-align: center;">
                                <button type="submit" class="btn btn-success" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    Insert
                                </button>

                                <button class="btn btn-danger" style="background-color: red; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    <a href="role.php" style="text-decoration: none; color: white;">Cancel</a>
                                </button>

                               <!-- <button style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    <a href="adminhome.php" style="text-decoration: none; color: white;">Go Home</a>
                                </button>  -->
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
