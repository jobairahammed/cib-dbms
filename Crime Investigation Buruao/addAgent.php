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
        <h1>Fill the form to Enter Agent</h1>
        <form action="addAgentData.php" method = "post" enctype = "multipart/form-data">
            <label>Name: <span style = "color: red;">*</span></label> <br/><input type="text" placeholder = "Enter Name" Name = "Name" required/> <br/>
            <label>Date Of Birth: <span style = "color: red;">*</span></label> <br/><input type="date" placeholder = "Enter DOB" Name = "DOB" required /> <br/>
            <label>Agent Key:<span style = "color: red;">*</span> </label><br/> <input type="text" placeholder = "Enter Agent Key" Name = "Key" required /> <br/>
            <label>Pseudo Name: <span style = "color: red;">*</span></label> <br/><input type="text" placeholder = "Enter Pseudo Name" Name = "PName" required /> <br/>
            <label>Rank: <span style = "color: red;">*</span></label> <br/><input type="text" placeholder = "Enter Rank" Name = "Rank"  required/> <br/>
            <label>Image: <span style = "color: red;">*</span></label> <br/><input type="file" required Name = "Img"/> <br/>
            <label>Password: <span style = "color: red;">*</span></label> <br/><input type="Passwprd" placeholder = "Give a Password" Name = "Pass" required/> <br/>
            <input type = "Reset" style = "height: 45px; cursor: pointer;"></input><input Type = "Submit" style = "height: 45px; cursor: pointer;"></input>
        </form>
    </div>





</body>
</html>