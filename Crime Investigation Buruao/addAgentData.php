<?php
    $name = $_POST["Name"]; $dob = $_POST["DOB"]; $key = $_POST["Key"]; $pname = $_POST["PName"];
    $rank = $_POST["Rank"]; $img = $_FILES["Img"]; $pass = $_POST["Pass"];
    #echo $name, $dob, $key, $pname, $rank, $img, $pass;
    $img_name = $_FILES["Img"]["name"];
    $tmp_name = $_FILES["Img"]["tmp_name"];
    $image_upload_path = "F:\\Xampp\htdocs\Crime Investigation Buruao\Images\\".$img_name;
    $image_path = "Images/".$img_name;
    echo $image_upload_path;
    move_uploaded_file($tmp_name, $image_upload_path);
    $con = mysqli_connect("localhost","root","","dbms");
    $cmd1 = "INSERT INTO `agent_details`(`Agent_Key`, `Name`, `Date_Of_Birth`, `Image`) VALUES ('".$key."', '".$name."', '".$dob."', '".$image_path."')";
    #echo "<br/>".$cmd1;
    $cmd2 = "INSERT INTO `agents`(`Type`, `Pseudo_Name`, `Agent_Key`) VALUES ('".$rank."','".$pname."','".$key."')";
    #echo "<br/>".$cmd2;
    $cmd3 = "INSERT INTO `agents_ranking`(`Pseudo_Name`, `Rank`) VALUES ('".$pname."','".$rank."')";
    #echo "<br/>".$cmd3;
    $cmd4 = "INSERT INTO `logininfo`(`UnserName`, `PASSWORD`) VALUES ('".$key."', '".$pass."')";
    mysqli_query($con, $cmd1); mysqli_query($con, $cmd2); mysqli_query($con, $cmd3); mysqli_query($con, $cmd4);
    header("location: agents.php");
?>