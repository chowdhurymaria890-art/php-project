<?php

include 'config.php';

$editId = $_GET['editId'] ?? '';

$query = "select * from student_information where id='$editId' ";
$result = mysqli_query($connection, $query);
$data = mysqli_fetch_assoc($result);

// print_r($data);
?>
<!DOCTYPE html>
<html>

<body>

    <h2>Edit your information</h2>


    <form action="task.php" method="POST">
        <label>Name:</label><br>
        <input type="text" name="Name" value="<?php echo $data['Name']; ?>"><br><br>
        <label>Email:</label><br>
        <input type="email" name="Email" value="<?php echo $data['Email']; ?>"><br><br>
        <input type="hidden" name="editId" value="<?php echo (int)$data['id']; ?>">
        <input type="hidden" name="Action" value="update">
        <input type="submit" value="Update">
</form>

</body>

</html>
