<?php include 'config.php'; ?>

<h2>Add Student</h2>

<form method="post">
Name: <input type="text" name="name"><br><br>
Department: <input type="text" name="department"><br><br>
<input type="submit" name="submit" value="Add">
</form>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $dept = $_POST['department'];

    mysqli_query($conn, "INSERT INTO students(name, department) 
                         VALUES('$name', '$dept')");
    
    echo "Student Added Successfully!";
}
?>