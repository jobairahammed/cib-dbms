<?php
    session_start();
    $userName = $_SESSION['User_Name'];

    
    if($userName == ""){
        header("location: LoginAdmin.php");
    }

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "dbms";
    $conn = mysqli_connect($servername, $username, $password, $database);

    $name = mysqli_query($conn, "SELECT * FROM `agent_details` WHERE `Agent_Key` = '".$userName."'") -> fetch_assoc();
    $rank = mysqli_query($conn, "SELECT * FROM `agents` WHERE `Agent_Key` = '".$userName."'") -> fetch_assoc();
    $type = $rank["Type"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "header.css">
    <link rel = "stylesheet" href = "agents.css">
    <title>CIB</title>
</head>
<body>
    
    <div class = "header">
        <div class = "upper">
            <div class = "logo">
                <img src="Images/CIB_Logo.png" alt="CIB_Logo">
                <h1>Crime Investigation<br/> Bureau</h1>
            </div>
            <div class = "profInfo">
                <div class  = "pro">
                    <?php echo "<p>".$name['Name']."</p>"?>
                    <a href="logout.php"><p>/Logout</p></a> 
                </div>
                <div class = "pic">
                   <?php  echo "<img src='".$name["Image"]."' alt='"."Agent Picture"."'>" ?>
                </div>
            </div>
        </div>


        <div class = "nav_bar">
            <a href="adminProfile.php"><button>Profile</button></a>
            <a href="agents.php"><button>Agents</button></a>
            <a href="missions.php"><button>Missions</button></a>
            <a href="criminals.php"><button>Criminals</button></a>
            <a href="teams.php"><button>Teams</button></a>
        </div>    
    </div>
    <div class = "Missions">
        <h1>Criminal Database</h1><br/><br/>
        <?php
        $con = mysqli_connect("localhost", "root", "", "dbms");
        $cmd = "SELECT * FROM `criminal` ";
        $result = mysqli_query($con, $cmd);
        echo "<table class = 'mission_table'> <tr><th>Criminal Name</th><th>Criminal Id</th><th>Special Identification</th><th>Activity</th><th>Image</th></tr>";
        if(mysqli_num_rows($result) > 0){
            while($row = $result -> fetch_assoc()){
                echo "<tr><td>".$row["Name"]."</td><td>".$row["Criminal_Id"]."</td><td>".$row["Special_Identification"]."</td><td>".$row["Activiti"]."</td><td><img src = '".$row["image"]."'alt = 'Criminal Photo' style = 'width: 90px; height: 100px'></td></tr>";
                }
        }
        echo "</table>";
        if($type == "Senior Security Officer"){
        echo "<a href = 'addCriminal.php'><button style = 'width: 200px; text-align: center; height: 30px; font-size: 20px; color: #000; margin: 20px; background: aqua; padding: 2px;'>Add Criminal?</button></a>";
        }
    ?>
    </div>

</body>
</html>