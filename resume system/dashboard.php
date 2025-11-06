<?php
session_start();
if (!isset($_SESSION["loggedin"])) {
    header("Location: login.php");
    exit;
}

include("db_connect.php");

// Update resume data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_resume"])) {
    $name = $_POST["name"];
    $title = $_POST["title"];
    $summary = $_POST["summary"];
    pg_query_params($conn, "UPDATE resume SET name=$1, title=$2, summary=$3 WHERE id=1", [$name, $title, $summary]);
    $message = "Resume updated successfully!";
}

// Fetch resume info
$result = pg_query($conn, "SELECT * FROM resume WHERE id=1");
$row = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Resume | Dashboard</title>
    <style>
        /* 🌸 Universal Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 0;
        }

        .container {
            background: white;
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            width: 480px;
            animation: fadeIn 0.8s ease;
        }

        h1 {
            color: #333;
            text-align: center;
            font-weight: 600;
            margin-bottom: 20px;
        }

        h3 {
            color: #333;
            margin-top: 25px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        label {
            display: block;
            font-size: 15px;
            font-weight: 500;
            color: #333;
            margin-bottom: 5px;
        }

        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1.5px solid #ccc;
            outline: none;
            font-size: 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus {
            border-color: #66a6ff;
            box-shadow: 0 0 5px rgba(102, 166, 255, 0.4);
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: linear-gradient(135deg, #66a6ff, #89f7fe);
            color: white;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        button:hover {
            background: linear-gradient(135deg, #5b8dfd, #70d7ff);
            transform: translateY(-1px);
        }

        .success {
            background: #e6ffed;
            color: #2e7d32;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
            border: 1px solid #c8e6c9;
        }

        hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 25px 0;
        }

        img {
            border-radius: 10px;
            margin-bottom: 10px;
        }

        a {
            color: #3a7bd5;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #005cbf;
        }

        .links {
            text-align: center;
            margin-top: 20px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 🌼 Responsive */
        @media (max-width: 520px) {
            .container {
                width: 90%;
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Edit Resume</h1>

        <?php if (!empty($message)) echo "<p class='success'>$message</p>"; ?>

        <form method="POST">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

            <label>Title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>

            <label>Summary</label>
            <textarea name="summary" rows="5" required><?php echo htmlspecialchars($row['summary']); ?></textarea>

            <button type="submit" name="update_resume">Update Resume</button>
        </form>

        <hr>

        <h3>Profile Picture</h3>

        <?php if (!empty($row['profile_img'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($row['profile_img']); ?>" width="120" alt="Profile Picture"><br>
        <?php endif; ?>

        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <label>Upload New Profile Picture</label>
            <input type="file" name="profile" required>
            <button type="submit">Upload</button>
        </form>

        <div class="links">
            <a href="index.php">🌍 View Public Resume</a> |
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
