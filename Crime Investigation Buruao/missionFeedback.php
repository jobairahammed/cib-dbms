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


    $missionCode = $_GET["code"];
    $missionFeedback = mysqli_query($conn, "SELECT * FROM `mission_feed_back` WHERE `Mission_Code` = '".$missionCode."'") -> fetch_assoc();
    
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

    <?php
        echo "<h1 style = 'text-align: center; color: aqua; font-size: 40px; margin: 5px; font-family: arial;'>".$missionFeedback["Mission_Name"]."</h1>";
        echo "<h1 style = 'text-align: center; color: aqua; font-size: 25px; margin: 5px; font-family: Times New Roman;'>".$missionFeedback["Mission_Code"]."</h1>";
        echo "<br><br>";
        echo "<p style = 'color: #fff; font-size: 20px; font-family: Times New Roman; margin: 2px; margin-left: 6px;'><i>Team Name:</i> ".$missionFeedback["Team_Name"]."</p>";
        echo "<p style = 'color: #fff; font-size: 20px; font-family: Times New Roman; margin: 2px; margin-left: 6px;'><i>Main Criminal: </i>".$missionFeedback["Main_Criminal"]."</p>";
        echo "<p style = 'color: #fff; font-size: 20px; font-family: Times New Roman; margin: 2px; margin-left: 6px;'><i>Remarks: </i>".$missionFeedback["Remarks"]."</p>";
        
    ?>

</body>
</html>