<!DOCTYPE html>
<html>

<body>

    <h2>LOGIN</h2>


    <form action="task.php" method="post">


        <label>Email:</label><br>
        <input type="email" name="email"><br><br>

        <label>Password:</label><br>
        <input type="password" name="pass"><br><br>

        <input type="hidden" name="action" value="lgn">
             <label>role</label><br>
        <Select name="role"> 
            <option value= "user">User</option>
        <option value= "admin">Admin</option>
        </Select><br><br>
        <input type="submit" value="Submit">
    </form>


</body>
</html>