<?php include('db.php'); 
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM students WHERE id=$id");
$student = $res->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $conn->query("UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id");
    header("Location: home.php");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="Style.css"></head>
<body>
    <div class="container">
        <h1>Edit Student Record</h1>
        <form method="POST">
            ID Number <input type="text" class="input-field" value="<?php echo $student['id_number']; ?>" disabled>
            Name <input type="text" name="name" class="input-field" value="<?php echo $student['name']; ?>">
            Email <input type="email" name="email" class="input-field" value="<?php echo $student['email']; ?>">
            Course <input type="text" name="course" class="input-field" value="<?php echo $student['course']; ?>">
            <button type="submit" class="btn-primary">Save Todo 💾</button>
        </form>
    </div>
</body>
</html>