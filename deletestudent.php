<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "adnan";

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$admn = "";
$name = "";
$dept = "";
$place = "";
$found = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['search'])) {
        $admn = $_POST['admn'];
        $sql = "SELECT * FROM students WHERE admn = '$admn'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $found = true;
            $row = $result->fetch_assoc();
            $name = $row['name'];
            $dept = $row['dept'];
            $place = $row['place'];
        } else {
            echo "No student found with admission number: $admn";
        }
    }

    if (isset($_POST['delete'])) {
        $admn = $_POST['admn'];
        $sql = "DELETE FROM students WHERE admn='$admn'";
        if ($conn->query($sql) === TRUE) {
            echo "Record deleted successfully";
        } else {
            echo "Error deleting record: " . $conn->error;
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <link rel="stylesheet" href="deletestudent.css">
</head>
<body>
    <form method="post">
        <h2>Delete Student</h2>
        <label>Admission Number:</label>
        <input type="text" name="admn" value="<?php echo $admn; ?>" required>
        <input type="submit" name="search" value="Search">

        <?php if ($found) { ?>
            <label>Name:</label>
            <input type="text" value="<?php echo $name; ?>" readonly>
            <label>Department:</label>
            <input type="text" value="<?php echo $dept; ?>" readonly>
            <label>Place:</label>
            <input type="text" value="<?php echo $place; ?>" readonly>
            <input type="hidden" name="admn" value="<?php echo $admn; ?>">
            <input type="submit" name="delete" value="Delete">
        <?php } ?>
    </form>
</body>
</html>
