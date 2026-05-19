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

    $teamName = $_GET["id"];
    #echo $teamName;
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
<table style = "border: 2px solid #fff; color: #fff; text-align: center; font-size: 18px; font-family: Times New Roman; margin: auto;">
                <tr style = "color: aqua;">
                    <th>Mission_Code</th>
                    <th>Mission_Name</th>
                    <th>Start_Date</th>
                    <th>Closing_Date</th>
                </tr>";
    <?php
        echo "<h1 style = 'text-align: center; color: aqua; font-size: 40px; margin: 5px; font-family: arial;'>Missions by ".$teamName."</h1>";
        $cmd = "SELECT mission_feed_back.Mission_Code, mission_feed_back.Mission_Name, mission_details.Start_Date, mission_details.Closing_Date FROM mission_feed_back JOIN mission_details ON mission_feed_back.Mission_Code = mission_details.Mission_Code WHERE mission_feed_back.Team_Name = '".$teamName."'";
        $res = mysqli_query($conn, $cmd);
        if(mysqli_num_rows($res) > 0){
            while ($out = $res -> fetch_assoc()){
                echo "<tr>
                    <td>".$out["Mission_Code"]."</td>
                    <td>".$out["Mission_Name"]."</td>
                    <td>".$out["Start_Date"]."</td>
                    <td>".$out["Closing_Date"]."</td>
                </tr>";
            }
        }
    ?>
</table>

</body>
</html>