<?php
ob_start(); // Start output buffering to prevent accidental output

session_start();  // Start session at the very beginning

// Database connection
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle logout
if (isset($_GET['page']) && $_GET['page'] === 'logout') {
    session_destroy();
    header("Location: ?page=home"); // Ensure no output before this
    exit;
}

$page = $_GET['page'] ?? 'adminlogin'; // Default page is adminlogin

// Redirect from adminlogin page if already logged in
if ($page === 'adminlogin' && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    header("Location: ?page=home"); // Redirect to home if already logged in
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>College Information System</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0 20px 40px 20px;
            background: linear-gradient(rgba(0, 0, 50, 0.6), rgba(0, 0, 50, 0.6)),
                        url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
            background-size: cover;
            color: #f0f0f0;
            min-height: 100vh;
            line-height: 1.6;
        }

        main {
            max-width: 900px;
            margin: 30px auto;
            background-color: rgba(255, 255, 255, 0.95);
            color: #222;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }

        h1 {
            color: #004080;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        nav {
            text-align: center;
            margin-bottom: 20px;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #007bff;
            font-weight: 600;
        }

        nav a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        hr {
            border: none;
            border-bottom: 2px solid #007bff;
            width: 50%;
            margin: 20px auto;
        }

        h2 {
            color: #004080;
            margin-bottom: 10px;
        }

        ul {
            list-style: none;
            padding: 0;
            max-width: 600px;
            margin: 10px auto 30px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
        }

        ul li {
            padding: 12px 20px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 15px;
            color: #333;
        }

        ul li:last-child {
            border-bottom: none;
        }

        ul li b {
            color: #007bff;
        }

        a.resource-link {
            color: #007bff;
            text-decoration: none;
        }

        a.resource-link:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
            color: #222;
        }

        input[type="text"], input[type="password"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        h3 {
            text-align: center;
            color: green;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }

        @media (max-width: 640px) {
            nav a {
                display: block;
                margin: 10px 0;
            }
            ul, form {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <main>
        <h1>🏫 College Information System</h1>

        <nav>
            <a href="?page=adminlogin">Admin Login</a> | 
            <a href="?page=home">Home</a> | 
            <a href="?page=announcements">Announcements</a> | 
            <a href="?page=resources">Resources</a> | 
            <a href="?page=faculty">Faculty</a> |
            <a href="?page=gallery">Gallery</a> |
            <a href="?page=faqs">FAQs</a> |
            <a href="?page=events">Events</a> |
            <a href="?page=contact">Contact</a> |
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
                <a href="?page=logout">Logout</a>
            <?php endif; ?>
        </nav>
        <hr>

        <?php
        // --- ADMIN LOGIN --- 
        if ($page == 'adminlogin'):
            if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
                header("Location: ?page=home");
                exit;
            }

            $error = '';
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $username = $conn->real_escape_string($_POST['username']);
                $password = $conn->real_escape_string($_POST['password']);

                // Simple plaintext password check (for demo only)
                $result = $conn->query("SELECT * FROM adminlogin WHERE username='$username' AND password='$password'");
                if ($result && $result->num_rows > 0) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_username'] = $username;
                    header("Location: ?page=home");
                    exit;
                } else {
                    $error = "Invalid username or password.";
                }
            }
        ?>
            <h2>Admin Login</h2>
            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form method="post">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required />

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required />

                <button type="submit">Login</button>
            </form>

        <?php
        // --- HOME --- 
        elseif ($page == 'home'):
        ?>
            <h2>Welcome Students & Faculty!</h2>
            <p style="text-align:center;">Check <b>announcements</b>, access <b>resources</b>, and <b>contact faculty</b>.</p>

        <?php
        // --- ANNOUNCEMENTS --- 
        elseif ($page == 'announcements'):
        ?>
            <h2>📢 Announcements</h2>
            <ul>
                <?php
                $result = $conn->query("SELECT * FROM announcements");
                while ($row = $result->fetch_assoc()) {
                    echo "<li><b>" . htmlspecialchars($row['title']) . "</b>: " . htmlspecialchars($row['content']) . "</li>";
                }
                ?>
            </ul>

        <?php
        // --- RESOURCES --- 
        elseif ($page == 'resources'):
        ?>
            <h2>📚 Resources</h2>
            <h3>🌐 General Resources</h3>
            <ul>
                <li><a class="resource-link" href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                <li><a class="resource-link" href="https://www.geeksforgeeks.org/" target="_blank">GeeksforGeeks</a></li>
            </ul>

            <h3>📖 Syllabus</h3>
            <ul>
                <li><a class="resource-link" href="syllabus.pdf" target="_blank">Syllabus (PDF)</a></li>

                <?php
                $result = $conn->query("SELECT * FROM syllabus");
                while ($row = $result->fetch_assoc()) {
                    $name = htmlspecialchars($row['name']);
                    $link = htmlspecialchars($row['link']);
                    echo "<li><a class='resource-link' href='{$link}' target='_blank'>{$name}</a></li>";
                }
                ?>
            </ul>

            <h3>📝 Lecture Notes</h3>
            <ul>
                <li><a class="resource-link" href="lecture1.pdf" target="_blank">Lecture 1 Notes</a></li>

                <?php
                $result = $conn->query("SELECT * FROM lecture_notes");
                while ($row = $result->fetch_assoc()) {
                    $name = htmlspecialchars($row['name']);
                    $link = htmlspecialchars($row['link']);
                    echo "<li><a class='resource-link' href='{$link}' target='_blank'>{$name}</a></li>";
                }
                ?>
            </ul>
        <?php
        // --- FACULTY --- 
        elseif ($page == 'faculty'):
        ?>
            <h2>👩‍🏫 Faculty Members</h2>
            <ul>
                <?php
                $result = $conn->query("SELECT * FROM faculty");
                while ($row = $result->fetch_assoc()) {
                    echo "<li><b>" . htmlspecialchars($row['name']) . "</b> — " . htmlspecialchars($row['department']) . " — <a href='mailto:" . htmlspecialchars($row['email']) . "'>" . htmlspecialchars($row['email']) . "</a></li>";
                }
                ?>
            </ul>

        <?php
        // --- GALLERY --- 
        elseif ($page == 'gallery'):
        ?>
            <h2>📸 Gallery</h2>
            <div style="display:flex; flex-wrap: wrap; justify-content:center; gap:15px;">
                <?php
                $result = $conn->query("SELECT * FROM gallery");
                while ($row = $result->fetch_assoc()) {
                    $img = htmlspecialchars($row['filename']);
                    $caption = htmlspecialchars($row['description']);
                    echo "<div style='flex: 0 0 200px; text-align:center; background:#fff; padding:10px; border-radius:8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'>";
                    echo "<img src='{$img}' alt='{$caption}' style='width:100%; border-radius:6px;' />";
                    echo "<p style='color:#004080; margin-top:5px;'>{$caption}</p>";
                    echo "</div>";
                }
                ?>
            </div>

        <?php
        // --- FAQS --- 
        elseif ($page == 'faqs'):
        ?>
            <h2>❓ Frequently Asked Questions</h2>
            <ul>
                <?php
                $result = $conn->query("SELECT * FROM faqs");
                while ($row = $result->fetch_assoc()) {
                    echo "<li><b>Q: " . htmlspecialchars($row['question']) . "</b><br> A: " . htmlspecialchars($row['answer']) . "</li>";
                }
                ?>
            </ul>

        <?php
        // --- EVENTS --- 
        elseif ($page == 'events'):
        ?>
            <h2>📅 Upcoming Events</h2>
            <ul>
                <?php
                $result = $conn->query("SELECT * FROM events ORDER BY date ASC");
                while ($row = $result->fetch_assoc()) {
                    echo "<li><b>" . htmlspecialchars($row['title']) . "</b> (" . htmlspecialchars($row['date']) . ")<br>" . htmlspecialchars($row['description']) . "</li>";
                }
                ?>
            </ul>

        <?php
        // --- CONTACT --- 
        elseif ($page == 'contact'):
        ?>
            <h2>📧 Contact Us</h2>
            <form method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required />

                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea>

                <button type="submit">Send</button>
            </form>

            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $name = $conn->real_escape_string($_POST['name']);
                $msg = $conn->real_escape_string($_POST['message']);
                $conn->query("INSERT INTO messages (name, message) VALUES ('$name', '$msg')");
                echo "<h3>✅ Thanks, " . htmlspecialchars($name) . "! Your message was saved.</h3>";
            }
            ?>

        <?php endif; ?>
    </main>
</body>
</html>
<?php ob_end_flush(); ?>

