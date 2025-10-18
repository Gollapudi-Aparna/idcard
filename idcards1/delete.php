
<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (!$link = mysqli_connect('localhost:3306',"root","")) {
    die("Database connection failed");
}

if (!mysqli_select_db($link,'student_allotment')) {
    die("Database selection failed");
}

if (isset($_POST['id'])) {
    $id = intval($_POST['id']); 
    $sql = "DELETE FROM students WHERE id = $id";
    if (mysqli_query($link, $sql)) {
        header("Location: view.php"); 
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($link);
    }
} else {
    echo "Invalid request!";
}
?>
<html>
    <p> deleted successfully </p>
    </html>