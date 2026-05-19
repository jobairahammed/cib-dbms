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

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "header.css">
    <link rel = "stylesheet" href = "addAgent.css">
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


    <div class = "addAgent">
        <h1>Create A new Mission!!!</h1>
        <form action="MissionData.php" method = "post" enctype = "multipart/form-data">
            <label>Mission Name: <span style = "color: red;">*</span></label> <br/><input type="text" placeholder = "Enter Mission Name" Name = "MissionName" required/> <br/>
            <label>Mission Code: <span style = "color: red;">*</span></label> <br/><input type="text" placeholder = "Enter Mission COde" Name = "MissionCode" required /> <br/>
            <label>Starting Date: <span style = "color: red;">*</span> </label><br/> <input type="date" placeholder = "" Name = "Sdate" required /> <br/>
            <label>Closing Date: <span style = "color: red;">*</span></label> <br/><input type="date" placeholder = "" Name = "Cdate" required /> <br/>
            <label>Team Name: <span style = "color: red;">*</span></label> <br/><input type="text" placeholder = "Team Name" Name = "TeamName"  required/> <br/>
            <label>Main Criminal: <span style = "color: red;">*</span></label> <br/><input type="text" required Name = "CriminalName" placeholder = "Main Criminal Name"/> <br/>
            <label>Remarks: </label> <br/><input type="Passwprd" placeholder = "Any Remarks?" Name = "Remarks" /> <br/>
            <input type = "Reset" style = "height: 45px; cursor: pointer;"></input><input Type = "Submit" style = "height: 45px; cursor: pointer;"></input>
        </form>
    </div>





</body>
</html>