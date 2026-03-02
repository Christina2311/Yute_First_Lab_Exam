<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="Style.css">
    <title>Student Records</title>
</head>
<body>
    <div class="container">
        <h1>Student Records</h1>
        <a href="create_student.php" style="text-decoration:none;">
            <div style="background:#1a1a1a; color:white; text-align:center; padding:10px; border-radius:4px; margin-bottom:20px;">Add Student +</div>
        </a>

        <?php
        $result = $conn->query("SELECT * FROM students");
        while($row = $result->fetch_assoc()):
        ?>
        <div class="student-card">
            <h3><?php echo $row['name']; ?></h3>
            <p><?php echo $row['email']; ?></p>
            <p><?php echo $row['id_number']; ?></p>
            <p><?php echo $row['course']; ?></p>
            
            <div class="menu-btn" onclick="toggleMenu(<?php echo $row['id']; ?>)">... ▾</div>
            <div id="dropdown-<?php echo $row['id']; ?>" class="dropdown-content">
                <a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="home.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete record?')">Delete</a>
            </div>
        </div>
        <?php endwhile; ?>

        <?php
        if(isset($_GET['delete'])){
            $id = $_GET['delete'];
            $conn->query("DELETE FROM students WHERE id=$id");
            header("Location: home.php");
        }
        ?>
    </div>

    <script>
        function toggleMenu(id) {
            var menu = document.getElementById('dropdown-' + id);
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
        }
    </script>
</body>
</html>