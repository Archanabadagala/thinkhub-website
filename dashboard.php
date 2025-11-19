<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","thinkhub");

// Add Idea
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $reg = $_POST['register_no'];
    $dept = $_POST['department'];
    $idea = $_POST['idea'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO ideas (name, register_no, department, idea, email) VALUES ('$name','$reg','$dept','$idea','$email')");
}

// Update Idea
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $reg = $_POST['register_no'];
    $dept = $_POST['department'];
    $idea = $_POST['idea'];
    $email = $_POST['email'];
    $conn->query("UPDATE ideas SET name='$name', register_no='$reg', department='$dept', idea='$idea', email='$email' WHERE id=$id");
}

// Delete Idea
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM ideas WHERE id=$id");
}

// Fetch all ideas
$result = $conn->query("SELECT * FROM ideas");

// Fetch idea for edit
$editIdea = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $editResult = $conn->query("SELECT * FROM ideas WHERE id=$id");
    $editIdea = $editResult->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ThinkHub Dashboard</title>
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['admin']; ?></h2>
<h3>Idea Submissions</h3>

<!-- Add / Edit Form -->
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $editIdea['id'] ?? ''; ?>">
    Name: <input type="text" name="name" value="<?php echo $editIdea['name'] ?? ''; ?>" required><br><br>
    Register No: <input type="text" name="register_no" value="<?php echo $editIdea['register_no'] ?? ''; ?>" required><br><br>
    Department: <input type="text" name="department" value="<?php echo $editIdea['department'] ?? ''; ?>" required><br><br>
    Idea: <textarea name="idea" required><?php echo $editIdea['idea'] ?? ''; ?></textarea><br><br>
    Email: <input type="email" name="email" value="<?php echo $editIdea['email'] ?? ''; ?>" required><br><br>
    <input type="submit" name="<?php echo isset($editIdea) ? 'update' : 'add'; ?>" value="<?php echo isset($editIdea) ? 'Update Idea' : 'Add Idea'; ?>">
</form>

<br><hr><br>

<!-- Idea List -->
<table border="1" cellpadding="5" cellspacing="0">
<tr>
<th>ID</th><th>Name</th><th>Register No</th><th>Department</th><th>Idea</th><th>Email</th><th>Actions</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['register_no']; ?></td>
    <td><?php echo $row['department']; ?></td>
    <td><?php echo $row['idea']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <a href="dashboard.php?edit=<?php echo $row['id']; ?>">Edit</a> | 
        <a href="dashboard.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="logout.php">Logout</a>
</body>
</html>