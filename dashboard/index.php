<?php
    session_start();
    if(!$_SESSION['isLogin']){
        echo "<script>alert('Please login first');</script>";
        echo '<script>window.location.href = "../auth/login.php"</script>';
    }
    else{
        if($_SESSION['role'] == 0){
            header('location: ../client/index.php');
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <style>
        body{
             background: linear-gradient(135deg, #0a1f44 0%, #1e3a8a 100%);
        }
        .head{
            font-size: 1.5rem;
            font-weight: bold;
            padding: 1.5rem 0;
            margin-left: 100px;
        }
        #btn{
            margin-left: 100px;
        }
    </style>
</head>

<body>
    <a href="../index.php" class="head" style="text-decoration: none;">HOME</a>
    <h1 class="head text-white">DASHBOARD</h1>
    <button type="button" id="btn" class="btn btn-primary"><a href="../auth/signup.php" class="text-decoration-none text-white">Add User</a></button>
    <div class="container w-100 h-100 d-flex justify-content-center align-content-center p-5">
        <table class="table w-75">
            <thead>
                <th class="bg-primary text-white border-none border-rounded">ID</th>
                <th class="bg-primary text-white border-none border-rounded">Name</th>
                <th class="bg-primary text-white border-none border-rounded">Email</th>
                <th class="bg-primary text-white border-none border-rounded">Password</th>
                <th class="bg-primary text-white border-none border-rounded">Actions</th>
            </thead>
            <tbody id="tableBody">
                <?php 
                include 'fetch.php';
                ?>
            </tbody>
        </table>

    </div>
</body>

</html>