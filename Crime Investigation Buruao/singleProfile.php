<?php
    session_start();
    $userName = $_SESSION['User_Name'];
    if($userName == ""){
        header("location: LoginAdmin.php");
    }
    $Key = $_GET["key"];

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "dbms";
    $conn = mysqli_connect($servername, $username, $password, $database);

    $name = mysqli_query($conn, "SELECT * FROM `agent_details` WHERE `Agent_Key` = '".$userName."'") -> fetch_assoc();
    $rank = mysqli_query($conn, "SELECT * FROM `agents` WHERE `Agent_Key` = '".$userName."'") -> fetch_assoc();
    $ad = mysqli_query($conn, "SELECT * FROM `agent_details` WHERE `Agent_Key` = '".$Key."'") -> fetch_assoc();
    $a = mysqli_query($conn, "SELECT * FROM `agents` WHERE `Agent_Key` = '".$Key."'") -> fetch_assoc();
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "header.css">
    <link rel = "stylesheet" href = "addAgent.css">
    <link rel = "stylesheet" href = "singleProfile.css">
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
    <?php?>
    
    

    <div class = "profile">
        <div class = "intropic">
        <div class = "intro">
        <h1><?php echo $ad["Name"];?></h1>
        <h3><?php echo $a["Type"];?></h3>
        <hr><hr>
        <p><i>Agent Key: </i> <?php echo $Key;?> </p>
        <p><i>Marital Status: </i> Married </p>
        <p><i>Agent Date Of Birth: </i> <?php echo $ad["Date_Of_Birth"];?> </p>
        <p><i>Pseudo Name: </i> <?php echo $a["Pseudo_Name"];?> </p>
        <p><i>Address: </i> Dhaka, Bangladesh </p>
        <p><i>Salary: </i> Hidden </p>
        <p><i>Remarks: </i> Golden Star </p>
        <p><i>Comment: </i> A brave courageous officer of CIB. Always tries to remove crime from the society and the country. He/She is selected for his merit, breave and active personality.  He is good in swimming, computing, shooting and analysing matters. He/She also has communication skills and is a self learner.Our govenrment is always proud for him/her.</p>
        
        </div>
        <div class = "pic">
            <?php echo "<img src= '".$ad["Image"]."' alt='Agent Photo'>"; ?>
        </div>        
        </div>
    </div>



</body>
</thml>