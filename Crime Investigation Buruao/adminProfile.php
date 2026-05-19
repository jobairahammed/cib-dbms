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
    $mission = mysqli_query($conn, "SELECT * FROM `mission_feed_back` WHERE `Team_Name` IN (SELECT `Team_Name` FROM `teams` WHERE `Agent_Key` = '".$userName."')");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "header.css">
    <link rel = "stylesheet" href = "profile.css">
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




    <div class = "profile">
        
        <div class = "abmis">
            <div class = "about" style = "margin: 0px; padding: 15px; height:67vh;">
                <?php echo "<h1 style = 'font-size:50px; font-family: cursive; margin: 2px;'>".$name['Name']."</h1>"?>
                <?php echo "<h3 style = 'font-size:30px; font-family: arial; margin: 2px;'>".$rank['Type']."</h3>"?> <hr style = "margin-top:2px; border: 2px solid black;"/><hr style = "margin-top:2px; border: 2px solid black;"/>
                <?php echo "<p style = 'font-size:18px; font-weight: bold; margin: 2px;'>Agent Key: ".$name['Agent_Key']."</p>"?>
                <?php echo "<p style = 'font-size:18px; font-weight: bold; margin: 2px;'>DOB: ".$name['Date_Of_Birth']."</p>"?>
                <?php echo "<p style = 'font-size:18px; font-weight: bold; margin: 2px;'>Pseudo Name: ".$rank['Pseudo_Name']."</p>"?>
            </div>

            <div class = "missions" style = "margin: 0px; padding: 15px;height:67vh; background-color: black;">
                <h1 style = "text-align: center; font-size: 40px; color: #fff; margin: 10px;">Missions Completed</h1>
                <table style = "margin: auto; 
                                border: 3px solid aqua;
                                color: #fff;                        
                                font-size: 21px;
                                text-align: center;                        
                                ">
                <?php
                $tdStyle = "style = 'border: 3px solid aqua;'";
                echo "<tr><th style = 'border: 3px solid aqua; padding: 7px;'>".'Mission Name'."</th><th style = 'border: 3px solid aqua; padding: 7px;'>".'Mission Code'."</th><th style = 'border: 3px solid aqua; padding: 7px;'>".'Team_Name'."</th><th style = 'border: 3px solid aqua; padding: 7px;'>".'Main_Criminal'."</th></tr>";
                        
                    if(mysqli_num_rows($mission) > 0){
                        while($missions = $mission -> fetch_assoc()){
                            echo "<tr><td style = 'border: 3px solid aqua; padding: 7px;'>".$missions['Mission_Name']."</td><td style = 'border: 3px solid aqua; padding: 7px;'>".$missions['Mission_Code']."</td><td style = 'border: 3px solid aqua; padding: 7px;'>".$missions['Team_Name']."</td><td style = 'border: 3px solid aqua; padding: 7px;'>".$missions['Main_Criminal']."</td></tr>";
                        }
                    }
                ?>
                </table>
            </div>
        </div>

        <div class = "photo">
        <?php  echo "<img src='".$name["Image"]."' alt='"."Agent Picture"."'>" ?>
        </div>

    </div>




</body>
</html>