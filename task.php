<?php
session_start();

include 'config.php';
if (isset($_POST['Action']) && $_POST['Action'] == 'update') {
    $id = (int)($_POST['editId'] ?? 0);
    $name = $_POST['Name'];
    $email = $_POST['Email'];

    $query = "UPDATE student_information
              SET Name='$name', Email='$email'
              WHERE id=$id";

    mysqli_query($connection, $query);

    header("Location: task.php");
    exit();
}
if (isset($_POST['email']) && $_POST['email'] !== '') {
    $_SESSION['fullname'] = $_POST['email'];
}

if (!isset($_SESSION['fullname'])) {
    header("Location: edit.php");
    exit();
}

$query = "SELECT * FROM student_information";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Database query failed: " . mysqli_error($connection));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Information</h1></h2><span style="color: green; font-size: 20px;text-align: center;">(You are logged in)</span>
    <h1>Welcome <?php echo $_SESSION['fullname']; ?></h1>
    <a href="logout.php">Logout</a>
    <table>
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Age</th>
        <th>Action</th>
    </tr>
<style>
    td{
         background-color: #b9b3b3; text-item:center; padding:20px;
        padding: 20px; font-size: 20px; text-align: center;border-radius: 10px;
}
</style>
    <?php while ($data = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $data['id']; ?></td>
        <td><?php echo $data['Name']; ?></td>
        <td><?php echo $data['Email']; ?></td>
        <td><?php echo $data['Subject']; ?></td>
        <td><?php echo $data['Age']; ?></td>
        <td>
            <a href="edit.php?editId=<?php echo $data['id']; ?>">Edit</a>
            <a href="edit.php?deleteId=<?php echo $data['id']; ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
    </table>
</body>
</html>

























