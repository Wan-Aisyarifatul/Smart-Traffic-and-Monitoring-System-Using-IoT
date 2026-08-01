<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin User Management</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: none;
            border: none;
            text-decoration: none;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            width: 100%;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        h2 {
            color: crimson;
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background-color: crimson;
            color: #fff;
        }

        td {
            background-color: #f8f8f8;
            color: #333;
        }

        tr:nth-child(even) td {
            background-color: #f2f2f2;
        }

        .action-btn {
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-btn {
            background-color: crimson;
            color: #fff;
            border: none;
        }

        .update-btn {
            background-color: darkblue;
            color: #fff;
            border: none;
        }

        .delete-btn:hover {
            background-color: darkred;
        }

        .update-btn:hover {
            background-color: navy;
        }

        .no-users {
            text-align: center;
            padding: 20px;
            font-size: 18px;
            color: #777;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        form label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        form input, form select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        form button {
            background-color: crimson;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            margin-top: 10px;
        }

        form button:hover {
            background-color: darkred;
        }

        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: flex-end;
        }

        .search-bar input, .search-bar button {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .search-bar button {
            background-color: #333;
            color: #fff;
            cursor: pointer;
        }

        .search-bar button:hover {
            background-color: crimson;
        }

        .form-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logout-btn {
            background-color: black;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            align-self: flex-end;
        }

        .logout-btn:hover {
            background-color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Database</h2>

        <!-- Search bar -->
        <div class="search-bar">
            <form method="GET" action="">
                <input type="text" name="search" placeholder=" Search The User" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <!-- User table -->
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>User Type</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Database connection details
                $servername = "localhost"; // Replace with your database server name
                $username = "root"; // Replace with your database username
                $password = ""; // Replace with your database password
                $dbname = "user_db"; // Replace with your database name

                // Create connection
                $conn = mysqli_connect($servername, $username, $password, $dbname);

                // Check connection
                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                // Handle delete request
                if (isset($_GET['delete'])) {
                    $deleteId = intval($_GET['delete']);
                    $deleteSql = "DELETE FROM user_form WHERE id = $deleteId";
                    if (mysqli_query($conn, $deleteSql)) {
                        echo "<script>alert('User deleted successfully');</script>";
                    } else {
                        echo "<script>alert('Error deleting user');</script>";
                    }
                }

                // Handle form submission (Add or Update User)
                if (isset($_POST['submit_user'])) {
                    $id = $_POST['id'];
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $password = md5($_POST['password']); // Hash password using MD5
                    $user_type = $_POST['user_type'];

                    // Check if ID is provided for update, otherwise insert new user
                    if (!empty($id)) {
                        $updateSql = "UPDATE user_form SET name='$name', email='$email', password='$password', user_type='$user_type' WHERE id=$id";
                        if (mysqli_query($conn, $updateSql)) {
                            echo "<script>alert('User updated successfully');</script>";
                        } else {
                            echo "<script>alert('Error updating user');</script>";
                        }
                    } else {
                        $insertSql = "INSERT INTO user_form (name, email, password, user_type) VALUES ('$name', '$email', '$password', '$user_type')";
                        if (mysqli_query($conn, $insertSql)) {
                            echo "<script>alert('User added successfully');</script>";
                        } else {
                            echo "<script>alert('Error adding user');</script>";
                        }
                    }
                }

                // Handle search
                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $searchSql = "SELECT * FROM user_form WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR user_type LIKE '%$search%'";
                $result = mysqli_query($conn, $searchSql);

                // Check if there are any rows
                if (mysqli_num_rows($result) > 0) {
                    // Output data of each row
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['user_type']) . "</td>";
                        echo "<td>";
                        echo "<button class='action-btn update-btn' onclick='editUser(" . intval($row['id']) . ", \"" . addslashes($row['name']) . "\", \"" . addslashes($row['email']) . "\", \"" . addslashes($row['user_type']) . "\")'>Edit</button>";
                        echo " ";
                        echo "<button class='action-btn delete-btn' onclick='confirmDelete(" . intval($row['id']) . ")'>Delete</button>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='no-users'>No users found</td></tr>";
                }

                // Close connection
                mysqli_close($conn);
                ?>
            </tbody>
        </table>

        <!-- Form container for adding/updating users -->
        <div class="form-container">
            <form method="POST" action="">
                <h3>Add or Update User</h3>
                <input type="hidden" id="update_id" name="id">
                <label for="name">Name:</label>
                <input type="text" id="update_name" name="name" required>
                <label for="email">Email:</label>
                <input type="email" id="update_email" name="email" required>
                <label for="password">Password:</label>
                <input type="password" id="update_password" name="password" required>
                <label for="user_type">User Type:</label>
                <select id="update_user_type" name="user_type" required>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                    <option value="driver">Driver</option>
                </select>
                <div class="form-actions">
                    <button type="submit" name="submit_user">Save</button>
                </div>
            </form>
        </div>

        <!-- Logout button -->
        <form action="logout.php" method="post">
            <button class="logout-btn" type="submit">Logout</button>
        </form>
    </div>

    <!-- JavaScript for delete and edit functions -->
    <script>
        function editUser(id, name, email, user_type) {
            document.getElementById('update_id').value = id;
            document.getElementById('update_name').value = name;
            document.getElementById('update_email').value = email;
            document.getElementById('update_user_type').value = user_type;
        }

        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this user?")) {
                window.location.href = 'admin.php?delete=' + id;
            }
        }
    </script>
</body>
</html>
