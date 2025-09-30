<?php
// create_post.php
require 'config.php';
require_login();

$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? "");
    $content = trim($_POST['content'] ?? "");

    if ($title === "" || $content === "") {
        $error = "Title and content are required.";
    } else {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $title, $content);
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: index.php");
                exit;
            } else {
                $error = "Database error: " . $stmt->error;
            }
        } else {
            $error = "Failed to prepare statement: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Post</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        header { margin-bottom: 20px; }
        .btn { padding: 8px 12px; background: #007BFF; color: white; text-decoration: none; border-radius: 4px; margin-right: 8px; }
        .btn:hover { background: #0056b3; }
        .alert { color: red; margin-bottom: 15px; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 15px; padding: 10px 15px; border: none; background: #28a745; color: white; border-radius: 4px; cursor: pointer; }
        button:hover { background: #218838; }
    </style>
</head>
<body>
    <header>
        <h1>Create Post</h1>
        <nav>
            <a class="btn" href="index.php">Back</a>
            <a class="btn" href="logout.php">Logout</a>
        </nav>
    </header>

    <?php if ($error): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" required>

        <label for="content">Content</label>
        <textarea id="content" name="content" rows="8" required></textarea>

        <button type="submit">Save</button>
    </form>
</body>
</html>
