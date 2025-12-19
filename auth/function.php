<?php
session_start();
    include ('../config.php');
    if(isset($_POST['btnSignup'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $psw = $_POST['psw'];
        $insert = "INSERT INTO `employee` (`name`,`email`,`psw`,`role`) VALUES('$name','$email','$psw','0')";
        $res = $con->query($insert);
        if($res){
            header('location: login.php');
        }
        else {
            echo '<script>alert("Sign Up fail")</script>';
        
        }
    }
    if(isset($_POST['btnLogin'])){
        $email = $_POST['email'];
        $psw = $_POST['psw'];
        $select = "SELECT `email`,`psw`,`role` FROM `employee` WHERE `email`='$email' AND `psw` = '$psw'";
        $res = $con->query($select);
        $_SESSION['isLogin'] = true;
        $row = $res->fetch_assoc();
        $_SESSION["role"] = $row['role'];
        if($email == $row['email'] && $psw == $row['psw']){
            if($row['role'] == 1){
                header('location: ../dashboard/index.php');
            }
            else{
                header('location: ../client/index.php');
            }
        }
        else {
            echo "<script>alert('Credential Incorrect')</script>"; 
            echo '<script>window.location.href = "login.php"</script>';
        }
    }
    if(isset($_POST['btnUpdate'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $psw = $_POST['psw'];
        $id = $_GET['id'];
        $update = "UPDATE `employee` SET `name`='$name', `email`='$email', `psw`='$psw' WHERE `id`= $id";
        $res = $con->query($update);
        if($res){
            header('location: ../dashboard/index.php');
        }
        else{
            echo "<script>alert('Update failed')</script>";
            echo '<script>window.location.href = "index.php"</script>';
        }
    }
?>
