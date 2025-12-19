<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
    <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            include '../config.php';
            $select = "SELECT * FROM `employee` WHERE id = $id";
            $res = $con->query($select);
            $row = mysqli_fetch_assoc($res);
        }
    ?>
    <div class="container w-50">
        <form action="../auth/function.php?id=<?php echo $id; ?>" method="post" class="form-control">
            <h1>EDIT</h1>
            <label for="" value="<?php echo $row['name']; ?>">Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>">
            <label for="">Email</label>
            <input type="email" name="email" class="form-control" id="" value="<?php echo $row['email']; ?>">
            <label for="">Password</label>
            <input type="password" name="psw" class="form-control" id="" value="<?php echo $row['psw']; ?>">
            <div class="d-flex justify-content-center align-items-center mt-5">
                <button type="submit" name="btnUpdate" class="btn btn-primary">UPDATE</button>
            </div>
        </form>
    </div>
</body>
</html>