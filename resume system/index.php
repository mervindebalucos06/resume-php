<?php
include("db_connect.php");

// Fetch resume data
$result = pg_query($conn, "SELECT * FROM resume WHERE id=1");
$row = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['name']); ?> | Computer Science Engineer Portfolio</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background-color: #0f172a; color: #e2e8f0; margin: 0; padding: 0; line-height: 1.6;">

    <!-- Header -->
    <header style="text-align: center; padding: 3rem 1rem; background: linear-gradient(135deg, #1e293b, #334155); box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
        <?php if (!empty($row['profile_img'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($row['profile_img']); ?>" alt="Profile Picture" style="width: 140px; height: 140px; border-radius: 50%; border: 3px solid #38bdf8; margin-bottom: 1rem;">
        <?php endif; ?>

        <h1 style="font-size: 2rem; color: #38bdf8; margin: 0;"><?php echo htmlspecialchars($row['name']); ?></h1>
        <h3 style="font-weight: 400; color: #94a3b8; margin: 0.5rem 0;"><?php echo htmlspecialchars($row['title']); ?></h3>
        <p style="font-style: italic; color: #cbd5e1; margin: 0;">Innovative Computer Science Engineer passionate about solving problems through technology.</p>
    </header>

    <!-- Main Content -->
    <main style="max-width: 900px; margin: 2rem auto; padding: 0 1rem;">

        <!-- About Section -->
        <section style="margin-bottom: 2rem;">
            <h2 style="color: #38bdf8; border-bottom: 2px solid #38bdf8; display: inline-block; margin-bottom: 1rem;">About Me</h2>
            <p style="margin: 0;"><?php echo nl2br(htmlspecialchars($row['summary'])); ?></p>
        </section>

        <!-- Skills Section -->
        <section style="margin-bottom: 2rem;">
            <h2 style="color: #38bdf8; border-bottom: 2px solid #38bdf8; display: inline-block; margin-bottom: 1rem;">Technical Skills</h2>
            <ul style="list-style: none; padding-left: 0; margin: 0;">
                <li style="background: #1e293b; padding: 0.6rem 1rem; margin: 0.5rem 0; border-radius: 6px;">Python, Java, C++</li>
                <li style="background: #1e293b; padding: 0.6rem 1rem; margin: 0.5rem 0; border-radius: 6px;">Web Development (HTML, CSS, JavaScript, React)</li>
                <li style="background: #1e293b; padding: 0.6rem 1rem; margin: 0.5rem 0; border-radius: 6px;">Database Management (PostgreSQL, MySQL)</li>
                <li style="background: #1e293b; padding: 0.6rem 1rem; margin: 0.5rem 0; border-radius: 6px;">Version Control (Git, GitHub)</li>
                <li style="background: #1e293b; padding: 0.6rem 1rem; margin: 0.5rem 0; border-radius: 6px;">AI & Machine Learning Basics</li>
            </ul>
        </section>

        <!-- Projects Section -->
        <section style="margin-bottom: 2rem;">
            <h2 style="color: #38bdf8; border-bottom: 2px solid #38bdf8; display: inline-block; margin-bottom: 1rem;">Featured Projects</h2>

            <div style="background: #1e293b; padding: 1rem; margin-bottom: 1rem; border-radius: 10px; transition: transform 0.3s;">
                <h3 style="color: #38bdf8; margin-top: 0;">Retirement Investment Planner (Pundar)</h3>
                <p style="margin: 0;">A Java-based system designed to help users plan and track retirement investments efficiently.</p>
            </div>

            <div style="background: #1e293b; padding: 1rem; margin-bottom: 1rem; border-radius: 10px; transition: transform 0.3s;">
                <h3 style="color: #38bdf8; margin-top: 0;">Fake News Detection System</h3>
                <p style="margin: 0;">Python project that uses machine learning to classify online news articles as real or fake.</p>
            </div>
        </section>

        <!-- Contact Section -->
        <section style="margin-bottom: 2rem;">
            <h2 style="color: #38bdf8; border-bottom: 2px solid #38bdf8; display: inline-block; margin-bottom: 1rem;">Contact</h2>
            <p>Email: <strong><?php echo htmlspecialchars($row['email']); ?></strong></p>
            <p>Location: <strong><?php echo htmlspecialchars($row['location']); ?></strong></p>
        </section>

        <!-- Admin Login -->
        <div style="text-align: center; margin-top: 2rem;">
            <a href="login.php" style="color: #38bdf8; text-decoration: none; font-weight: bold;">🔐 Admin Login</a>
        </div>

    </main>

    <!-- Footer -->
    <footer style="text-align: center; padding: 1rem; background: #1e293b; color: #94a3b8; font-size: 0.9rem;">
        <p style="margin: 0;">© <?php echo date("Y"); ?> <?php echo htmlspecialchars($row['name']); ?> | All Rights Reserved</p>
    </footer>
</body>
</html>
