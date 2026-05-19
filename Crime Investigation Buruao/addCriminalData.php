<?php
    $name = $_POST["CName"]; $ID = $_POST["ID"]; $act = $_POST["Activity"]; $spid = $_POST["SPid"];
    $img = $_FILES["Img"]; 
    $img_name = $_FILES["Img"]["name"];
    $tmp_name = $_FILES["Img"]["tmp_name"];
    $image_upload_path = "F:\\Xampp\htdocs\Crime Investigation Buruao\Images\\".$img_name;
    $image_path = "Images/".$img_name;
    echo $image_upload_path;
    move_uploaded_file($tmp_name, $image_upload_path);
    $con = mysqli_connect("localhost","root","","dbms");
    $cmd1 = "INSERT INTO `criminal`(`Criminal_Id`, `Name`, `Special_Identification`, `image`, `Activiti`) VALUES ('".$ID."','".$name."','".$spid."','".$image_path."','".$act."')";
    echo $cmd1;
    mysqli_query($con, $cmd1);
    header("location: criminals.php");
?>