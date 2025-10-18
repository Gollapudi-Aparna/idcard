<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (!$link = mysqli_connect('localhost:3306',"root","")) {
    echo 'Could not connect to mysql';
    exit;
}

if (!mysqli_select_db($link,'student_allotment')) {
    echo 'Could not select database';
    exit;
}

$sql    = 'SELECT * FROM students ORDER BY id';
$result = mysqli_query($link,$sql);
if (!$result) {
    echo "DB Error, could not query the database\n";
    echo 'MySQL Error: ' . mysqli_error($link);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:#32b18dff;
            margin: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 95%;
            margin: 20px auto;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 14px 16px;
            text-align: center;
            font-size: 15px;
        }
        th {
            background: #072c18ff;
            color: white;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #e9f3ff;
            transition: 0.3s;
        }
        img {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 3px;
        }
        .btn {
            padding: 6px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #b02a37;
        }
        .btn-edit {
            background: #28a745;
            color: white;
        }
        .btn-edit:hover {
            background: #1e7e34;
        }
        .link {
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
            color: #0c0e0cff;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h2>Student Records</h2>
    <a href="student_login.php" class="link">Student Login</a>
    <a href="logout.php" class="link"> Log out</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Student Phone</th>
            <th>Father Name</th>
            <th>Father Phone</th>
            <th>Branch</th>
            <th>Photo</th>
            <th>Delete</th>
            <th>Edit</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['student_phone']; ?></td>
            <td><?php echo $row['father_name']; ?></td>
            <td><?php echo $row['father_phone']; ?></td>
            <td><?php echo $row['branch']; ?></td>
            <td>
                <?php if (!empty($row['photo'])) { ?>
                    <img src="data:image/jpeg;base64,<?php echo base64_encode($row['photo']); ?>" 
                         alt="Photo" width="80" height="80">
                <?php } else { ?>
                    <span style="color:#888;">No Photo</span>
                <?php } ?>
            </td>
            <td>
                <form method="POST" action="delete.php" 
                      onsubmit="return confirm('Are you sure you want to delete this record?');">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="btn btn-delete">Delete</button>
                </form>
            </td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
mysqli_free_result($result);
?>
