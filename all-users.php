<?php
    session_start();

    if(!$_SESSION['id']) {
       header('location:task.php'); 
       return;
    }
    
    include 'config.php';

    $query      = "select * from student_information";
    $result     = mysqli_query($connection, $query);
    $total_rows = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css" />
</head>

<body>

    <?php
        if (isset($_SESSION['Name'])) {
        ?>


    <h2> Welcome <?php echo $_SESSION['Name']; ?></h2>
    <a href="logout.php">Logout</a>

    <?php } ?>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Age</th>
            <th>Actions</th>

        </tr>

        <?php

            for ($i = 0; $i < $total_rows; $i++) {
                $data = mysqli_fetch_assoc($result);

            ?>

        <tr>
            <td> <?php echo $data['id']; ?></td>
            <td><?php echo $data['Name']; ?></td>
            <td><?php echo $data['Email']; ?></td>
            <td><?php echo $data['Subject']; ?></td>
            <td><?php echo $data['Age']; ?></td>
            <td>
                <a href="all-users.php?editId=<?php echo $data['id']?>">Edit</a>
                <a>Delete</a>
            </td>
        </tr>

        <?php }?>
    </table>

</body>

</html> 