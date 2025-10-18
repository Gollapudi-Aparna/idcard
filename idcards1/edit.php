<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (!$link = mysqli_connect('localhost:3306', "root", "")) {
    die('Could not connect to MySQL');
}

if (!mysqli_select_db($link, 'student_allotment')) {
    die('Could not select database');
}

// --- Update student (if form submitted) ---
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($link, $_POST['name']);
    $student_phone = mysqli_real_escape_string($link, $_POST['student_phone']);
    $father_name = mysqli_real_escape_string($link, $_POST['father_name']);
    $father_phone = mysqli_real_escape_string($link, $_POST['father_phone']);
    $branch = mysqli_real_escape_string($link, $_POST['branch']);

    // Handle photo update (optional)
    if (!empty($_FILES['photo']['tmp_name'])) {
        $photo = addslashes(file_get_contents($_FILES['photo']['tmp_name']));
        $sql = "UPDATE students SET 
                    name='$name',
                    student_phone='$student_phone',
                    father_name='$father_name',
                    father_phone='$father_phone',
                    branch='$branch',
                    photo='$photo'
                WHERE id=$id";
    } else {
        $sql = "UPDATE students SET 
                    name='$name',
                    student_phone='$student_phone',
                    father_name='$father_name',
                    father_phone='$father_phone',
                    branch='$branch'
                WHERE id=$id";
    }

    if (mysqli_query($link, $sql)) {
        header("Location: view.php"); // redirect back to records page
        exit();
    } else {
        die("Error updating record: " . mysqli_error($link));
    }
}

// --- Fetch student (for display) ---
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} elseif (isset($_POST['id'])) {
    $id = intval($_POST['id']);
} else {
    die("No student ID provided.");
}

$result = mysqli_query($link, "SELECT * FROM students WHERE id=$id");
if ($result && mysqli_num_rows($result) > 0) {
    $student = mysqli_fetch_assoc($result);
} else {
    die("No student found with ID: $id");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial, sans-serif; background:#32b18dff; margin: 20px; }
        h2 { text-align: center; color: #333; }
        form {
            width: 400px; margin: 20px auto; background: #fff; padding: 20px;
            border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="file"] {
            width: 100%; padding: 8px; margin-top: 4px;
            border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            margin-top: 20px; padding: 10px 16px; background: #28a745;
            border: none; color: white; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #1e7e34; }
        .photo-preview { margin-top: 10px; text-align: center; }
        .photo-preview img { border-radius: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h2>Edit Student Record</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>">

        <label>Student Phone:</label>
        <input type="text" name="student_phone" value="<?php echo htmlspecialchars($student['student_phone']); ?>">

        <label>Father Name:</label>
        <input type="text" name="father_name" value="<?php echo htmlspecialchars($student['father_name']); ?>">

        <label>Father Phone:</label>
        <input type="text" name="father_phone" value="<?php echo htmlspecialchars($student['father_phone']); ?>">

        <label>Branch:</label>
        <input type="text" name="branch" value="<?php echo htmlspecialchars($student['branch']); ?>">

        <label>Photo:</label>
        <input type="file" name="photo">
        <div class="photo-preview">
            <p>Current Photo:</p>
            <?php if (!empty($student['photo'])) { ?>
                <img src="data:image/jpeg;base64,<?php echo base64_encode($student['photo']); ?>" width="120" height="120" alt="Photo">
            <?php } else { ?>
                <p>No photo available</p>
            <?php } ?>
        </div>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
