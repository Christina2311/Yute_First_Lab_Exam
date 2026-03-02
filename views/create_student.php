<?php include('db.php'); 
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_num = $_POST['id_number'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $conn->query("INSERT INTO students (id_number, name, email, course) VALUES ('$id_num', '$name', '$email', '$course')");
    header("Location: home.php");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="Style.css"></head>
<body>
    <div class="container">
        <h1>Create Student Record</h1>
        <form method="POST">
            ID Number <input type="text" name="id_number" class="input-field">
            Name <input type="text" name="name" class="input-field">
            Email <input type="email" name="email" class="input-field">
            Course <input type="text" name="course" class="input-field">
            <button type="submit" class="btn-primary">Add Student →]</button>
            <a href="home.php">Cancel</a>
        </form>
    </div>
</body>
</html>