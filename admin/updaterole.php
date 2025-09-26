<html>
<head>
    <title>Update Role</title>
</head>
<body>

<?php
require_once("config/connection.php");

if (isset($_GET['Roid'])) {
    $id = $_GET['Roid'];

    $sql = "SELECT * FROM role WHERE Role_Id = '".$id."'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["ro_name"])) {
        $Role_name = $_POST["ro_name"];
        
        if ($Role_name != '') {
            $Role_name = mysqli_real_escape_string($conn, $Role_name);
            
            $sql = "UPDATE role SET Role_Name='" . $Role_name . "' WHERE Role_Id= '" . $id . "'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location: role.php");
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
                        <u><h4 class="title" style="font-weight: 600; color: #34495e;">Update Role</h4></u>
                    </div>
                    <div class="content" style="text-align: center;">
                        <form name="update_role" method="POST">
                            <div class="form-group" style="text-align: left;">
                                <label style="font-weight: 600;">Role Name </label>
                                <input type="text" name="ro_name" class="form-control" value="<?php echo $row['Role_Name']; ?>" required>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <button type="submit" class="btn btn-info" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    Update
                                </button>

                                <button type="button" class="btn btn-danger" style="background-color: red; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    <a href="role.php" style="text-decoration: none; color: white;">Cancel</a>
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
