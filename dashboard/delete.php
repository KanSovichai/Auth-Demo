<?php
    if(isset($_GET['id'])){
        include '../config.php';
        $id = $_GET['id'];
        $select = "SELECT * FROM `employee` WHERE id = $id";
        $res = $con->query($select);
        $row = mysqli_fetch_assoc($res);
        if($row['role'] == 1){
            echo "<script>alert('Admin user cannot be deleted')</script>";
            echo '<script>window.location.href = "index.php"</script>';
            exit();
        }
        $delete = "DELETE FROM `employee` WHERE `id`= $id";
        $res = $con->query($delete);
        if($res){
            header('location: index.php');
        }
        else{
            echo "<script>alert('Delete failed')</script>";
            echo '<script>window.location.href = "index.php"</script>';
        }
    }
?>