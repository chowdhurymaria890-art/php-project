<?php
   $sts = $_GET['info'] ?? '';

include("config.php");
?><?php
$Name  = $_POST['Name'] ?? '';
$Email = $_POST['Email'] ?? '';
$sub  = $_POST['Subject'] ?? '';
$age   = $_POST['Age'] ?? '';

$query = "INSERT INTO student_information(Name, Email, Subject,Age)
          VALUES ('$Name', '$Email', '$subject', '$age')";

mysqli_query($connection, $query);

?>
<!DOCTYPE html>
<html>
<body>

    <h2>HTML Forms</h2>

    <form action="" method="POST">
        <label>Name:</label><br>
        <input type="text" name="Name"><br><br>

        <label>Email:</label><br>
        <input type="email" name="Email"><br><br>

        <label>Subject:</label><br>
        <input type="text" name="Subject"><br><br>

        <label>Age:</label><br>
        <input type="number" name="Age"><br><br>


        <input type="submit" value="Submit">




    </form>

</body>
</html>
