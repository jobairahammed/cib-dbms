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
        <h1>Intelligence Team</h1><br><br>
        <?php
        $con = mysqli_connect("localhost", "root", "", "dbms");
        $cmd = "SELECT * FROM `teams` ";
        $result = mysqli_query($con, $cmd);
        echo "<table class = ".'mission_table'."> <tr><th>".'Team Name'."</th><th>".'Team Leader'."</th>";
        if($type == "Senior Security Officer")
        {echo "<th><a href = 'addTeam.php'><button>".'Create Team'."</button> </a></th></tr>";}
        else{echo "<th></th></tr>";}
        if(mysqli_num_rows($result) > 0){
            while($row = $result -> fetch_assoc()){
                $AName = mysqli_query($con, "SELECT `Name` from `agent_details` WHERE `Agent_Key` = '".$row["Agent_Key"]."'") -> fetch_assoc();
                echo "<tr><td>".$row["Team_Name"]."</td><td>".$AName["Name"]."</td><td><a href = 'attemps.php?id=".$row["Team_Name"]."'><button>".'Attempt Mission'."</button> </a></td></tr>";
            }
        }
        echo "</table>"
    ?>
    </div>



</body>
</html>