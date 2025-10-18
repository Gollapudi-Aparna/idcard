<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bulk Student Entry</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #e0f7fa, #e0f2f1);
            padding: 20px;
            color: #333;
        }
        .header-container {
            display: flex;
            align-items: center;
            justify-content: center;   /* centers logo + title */
            position: relative;        /* so nav-left can be positioned */
            margin-bottom: 30px;
        }
        .header-container img {
            height: 100px;
            width: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #004d40;
            margin-right: 20px;
        }
        h1 {
            color: #004d40;
            font-size: 28px;
            margin: 0;
        }
        /* Navigation links on left */
        .nav-left {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
        }
        .nav-left a {
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
            color: #004d40;
            padding: 6px 12px;
            border-radius: 6px;
            transition: background 0.3s ease;
        }
        .nav-left a:hover {
            background: #b2dfdb;
        }
        .student-block {
            background-color: #ffffff;
            padding: 25px;
            margin-bottom: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .student-block:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }
        .student-block h3 {
            color: #00695c;
            border-bottom: 2px solid #b2dfdb;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        video, canvas {
            width: 250px;
            height: 250px;
            border: 2px dashed #004d40;
            border-radius: 10px;
            margin-bottom: 10px;
            background-color: #fafafa;
        }
        img.student-photo {
            width: 250px;
            height: 250px;
            border-radius: 10px;
            border: 4px solid #004d40;
            object-fit: cover;
            margin-bottom: 10px;
            display: none;
        }
        input[type="text"], select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
            font-size: 14px;
        }
        button.capture-btn {
            padding: 10px 20px;
            background-color: #00897b;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            margin-bottom: 10px;
        }
        button.capture-btn:hover {
            background-color: #00695c;
        }
        button.submit-all {
            padding: 14px 28px;
            font-size: 16px;
            background-color: #388e3c;
            color: white;
            border: none;
            border-radius: 12px;
            display: block;
            margin: 40px auto;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button.submit-all:hover {
            background-color: #327849ff;
        }
    </style>
</head>
<body>

    <div class="header-container">
        <div class="nav-left">
            <a href="logout.php">logout</a>
            <a href="view.php">view</a>
        </div>
        <img src="s.png" alt="Logo">
        <h1>📋 GVPCEW(A) Student ID Form</h1>
    </div>

    <form action="student_form.php" method="POST">
        <?php for ($i = 1; $i <= 4; $i++): ?>
        <div class="student-block">
            <h3>Student <?= $i ?></h3>
            <video id="video<?= $i ?>" autoplay></video><br>
            <canvas id="canvas<?= $i ?>" style="display:none;"></canvas>
            <img id="img<?= $i ?>" class="student-photo" />
            <br>
            <button type="button" class="capture-btn" onclick="capture(<?= $i ?>)">📸 Capture</button>
            <input type="hidden" name="students[<?= $i ?>][photo]" id="photo<?= $i ?>">
            <input type="text" name="students[<?= $i ?>][id]" placeholder="ID">
            <input type="text" name="students[<?= $i ?>][name]" placeholder="Name">
            <input type="text" name="students[<?= $i ?>][student_phone]" placeholder="Phone Number">
            <input type="text" name="students[<?= $i ?>][father_name]" placeholder="Father Name">
            <input type="text" name="students[<?= $i ?>][father_phone]" placeholder="Father Phone Number">
            <select name="students[<?= $i ?>][branch]">
                <option value="">--Select Branch--</option>
                <option value="CSE">CSE</option>
                <option value="ECE">ECE</option>
                <option value="EEE">EEE</option>
                <option value="CSE(AI-ML)">CSE(AI-ML)</option>
                <option value="CSE(CYBER)">CSE(CYBER)</option>
            </select>
        </div>
        <?php endfor; ?>
        <button type="submit" class="submit-all">🚀 Submit All Students</button>
    </form>

    <script>
        for (let i = 1; i <= 4; i++) {
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(stream => document.getElementById('video' + i).srcObject = stream)
                .catch(err => console.error(err));
        }

        function capture(i) {
            const video = document.getElementById('video' + i);
            const canvas = document.getElementById('canvas' + i);
            const photoInput = document.getElementById('photo' + i);
            const img = document.getElementById('img' + i);

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            const imageData = canvas.toDataURL('image/png');
            photoInput.value = imageData;
            img.src = imageData;
            img.style.display = 'block';
            video.style.display = 'none';
        }
    </script>
</body>
</html>
