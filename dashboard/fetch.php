<?php
    include '../config.php';
    $select = "SELECT *FROM `employee`";
    $res = $con->query($select);
    
    while($row = mysqli_fetch_assoc($res)){
        echo '
            <tr>
                    <td class="text-black border-none border-rounded">'.$row['id'].'</td>
                    <td class="text-black border-none border-rounded">'.$row['name'].'</td>
                    <td class="text-black border-none border-rounded">'.$row['email'].'</td>
                    <td class="text-black border-none border-rounded">'.$row['psw'].'</td>
                    <td class="text-black border-none border-rounded">
                        <button class="btn btn-info"><a href="edit.php?id='.$row['id'].'" style="text-decoration: none; color: white;">Edit</a></button>
                        <button class="btn btn-danger"><a href="delete.php?id='.$row['id'].'" style="text-decoration: none; color: white;">Delete</a></button>
                    </td>
                </tr>
        ';
    }
?>

