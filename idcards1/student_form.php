<?php
include 'includes/db.php';

$cards = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['students'])) {
    $students = $_POST['students'];

    foreach ($students as $s) {
        if (!empty($s['student_phone']) && !empty($s['photo'])) {
            $photo_data = str_replace('data:image/png;base64,', '', $s['photo']);
            $photo_data = str_replace(' ', '+', $photo_data);
            $image_binary = base64_decode($photo_data);

            $sql = "INSERT INTO students (id, name, student_phone, father_name, father_phone, branch, photo)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE 
                        id=VALUES(id),
                        name=VALUES(name), father_name=VALUES(father_name), 
                        father_phone=VALUES(father_phone), branch=VALUES(branch), photo=VALUES(photo)";

            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }

            $null = NULL;
            $stmt->bind_param("isssssb", 
                $s['id'],
                $s['name'], 
                $s['student_phone'], 
                $s['father_name'], 
                $s['father_phone'], 
                $s['branch'], 
                $null
            );
            $stmt->send_long_data(6, $image_binary);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare("SELECT * FROM students WHERE student_phone = ?");
            $stmt->bind_param("s", $s['student_phone']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $cards[] = $row;
            }
            $stmt->close();
        }
    }
} else {
    echo "❌ Invalid submission.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Cards</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f3f3;
            margin: 0;
            padding: 20px;
        }
        .cards-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .main-container {
            position: relative;
            width: 9.5cm;
            height: 5.5cm;
            border: 2px solid #000;
            background-color: white;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }
        .background-logo {
            position: absolute;
            top: 60%;
            left: 55%;
            transform: translate(-50%, -50%);
            opacity: 0.1;
            width: 30%;
            height: 40%;
            z-index: 0;
            border-radius: 60%;
        }
        .header, .card, .footer {
            position: relative;
            z-index: 1;
        }
        .header {
            background-color: #0f7090ff;
            color: black;
            text-align: center;
            padding: 5px 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .header img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        .header-text {
            text-align: left;
        }
        .header-text .college-name {
            color: yellow;
            font-weight: bold;
            font-size: 14px;
        }
        .header-text .sub-name {
            color: black;
            font-size: 10px;
            margin-top: 2px;
        }
        .card {
            display: flex;
            flex: 1;
            padding: 5px;
            align-items: center;
        }
        .photo {
            flex: 1;
            padding: 5px;
        }
        .photo img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border: 3px solid #000;
            box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .details {
            flex: 2;
            text-align: left;
            padding: 5px;
            font-size: 11px;
        }
        .info-item {
            margin: 2px 0;
            font-size: 11px;
        }
        .info-item strong {
            font-weight: bold;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #0f7090ff;
            color: black;
            padding: 5px 8px;
            font-size: 10px;
            font-weight: bold;
        }
        .footer .branch {
            color: yellow;
        }
        .footer .location {
            color: black;
        }
        .footer .gvpw {
            color: yellow;
        }
        .student-id {
            font-size: 20px;
            font-weight: bold;
        }
        .print-btn {
            margin: 20px auto;
            display: block;
            padding: 10px 16px;
            font-size: 14px;
            background-color: #0f7090;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        @media print {
            .print-btn {
                display: none;
            }
            body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                background-color: #f3f3f3 !important;
            }
            .main-container, .header, .footer {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
<div class="cards-container">
<?php foreach ($cards as $row): ?>
    <div class="main-container">
        <img src="s.png" alt="Background Logo" class="background-logo">
        <div class="header">
            <img src="s.png" alt="College Logo">
            <div class="header-text">
                <div class="college-name">Gayatri Vidya Parishad</div>
                <div class="sub-name">College of Engineering for Women(A)</div>
            </div>
        </div>
        <div class="card">
            <div class="photo">
                <?php if (!empty($row['photo'])): ?>
                    <img src="data:image/jpeg;base64,<?= base64_encode($row['photo']) ?>" alt="Student Photo">
                <?php else: ?>
                    <p>No Photo</p>
                <?php endif; ?>
            </div>
            <div class="details">
                <div class="info-item"><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></div>
                <div class="info-item"><strong>Phone:</strong> <?= htmlspecialchars($row['student_phone']) ?></div>
                <div class="info-item"><strong>Father's Name:</strong> <?= htmlspecialchars($row['father_name']) ?></div>
                <div class="info-item"><strong>Father's PhNo:</strong> <?= htmlspecialchars($row['father_phone']) ?></div>
                <div class="info-item student-id"><strong>ID:</strong> <?= htmlspecialchars($row['id']) ?></div>
            </div>
        </div>
        <div class="footer">
            <div class="branch"><?= htmlspecialchars($row['branch']) ?></div>
            <div class="location">Madhurawada, Visakhapatnam - 48</div>
            <div class="gvpw">GVPW</div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<button onclick="window.print()" class="print-btn">🖨️ Print All Cards</button>
<button onclick="window.location.href='student_login.php'" class="print-btn">👩‍🎓 Student Login</button>

</body>
</html>
