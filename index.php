<?php
$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$dbname = "portal_db";
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

$table_sql = "CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($table_sql);

session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];

    $stmt = $conn->prepare("INSERT INTO events (title, description, event_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $event_date);
    if ($stmt->execute()) {
        $_SESSION['message'] = "&#9989; Event added successfully!";
    } else {
        $_SESSION['message'] = "&#10060; Error adding event.";
    }
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$sql = "SELECT * FROM events ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);

$message = "";
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portal Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f5;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px;
        }
        .container {
            background: #c62828;
            color: white;
            padding: 25px;
            border-radius: 15px;
            width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        h1, h2 {
            text-align: center;
        }
        input[type=text], input[type=date], textarea {
            width: 95%;
            padding: 8px;
            margin: 8px 0;
            border-radius: 6px;
            border: none;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #19ffff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #0ff;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        ul li {
            background: white;
            color: black;
            margin: 10px 0;
            padding: 10px;
            border-radius: 8px;
        }
        strong {
            color: #c62828;
        }
        .message {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>&#127891; Portal Dashboard</h1>

    <?php if($message) echo "<p class='message'>$message</p>"; ?>

    <h2>&#10133; Add New Event</h2>
    <form method="post" action="">
        <input type="text" name="title" placeholder="Event Title" required><br>
        <textarea name="description" placeholder="Event Description" required></textarea><br>
        <input type="date" name="event_date" required><br>
        <button type="submit">Add Event</button>
    </form>

    <h2>&#128197; Latest 5 Events</h2>
    <ul>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<li>";
                echo "<strong>" . htmlspecialchars($row['title']) . "</strong> - ";
                echo htmlspecialchars($row['event_date']) . "<br>";
                echo htmlspecialchars($row['description']);
                echo "</li>";
            }
        } else {
            echo "<li>No events found.</li>";
        }
        ?>
    </ul>
</div>
</body>
</html>