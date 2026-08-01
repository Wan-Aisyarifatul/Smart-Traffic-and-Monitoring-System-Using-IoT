<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            background-color: #e6e6fa; /* Pale purple background */
            color: #333; /* Darker text color for contrast */
        }
        .container {
            text-align: center;
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 600px;
        }
        h1 {
            color: #4b0082; /* Indigo color */
            margin-bottom: 20px;
            font-size: 2em;
        }
        p {
            color: #555;
            font-size: 1.1em;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px;
            color: #fff;
            background-color: #4b0082; /* Indigo color */
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
            font-size: 1.1em;
        }
        .btn:hover {
            background-color: #2e004d; /* Darker shade of indigo */
        }
        .image-container img {
            width: 100%;
            max-width: 500px; /* Larger image size */
            height: auto;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Smart Traffic System Using IoT</h1>
        <div class="image-container">
            <img src="traffic_image.jpg" alt="Welcome Image">
        </div>
        <?php if(isset($_SESSION['username'])): ?>
            <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! You are logged in.</p>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="login_form.php" class="btn">Login</a>
            <a href="register_form.php" class="btn">Register</a>
        <?php endif; ?>
    </div>
</body>
</html>
