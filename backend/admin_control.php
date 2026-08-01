<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Control</title>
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
      background: #f8f9fa; /* Light grey background */
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      text-align: center;
    }

    .traffic-light {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .traffic-btn {
      background-color: #333;
      color: #fff;
      border: none;
      padding: 10px 20px;
      font-size: 18px;
      cursor: pointer;
      border-radius: 5px;
      margin-right: 20px;
    }

    .traffic-btn:hover {
      background-color: #555;
    }

    .logout-btn {
      background-color: #333;
      color: #fff;
      border: none;
      padding: 10px 20px;
      font-size: 18px;
      cursor: pointer;
      border-radius: 5px;
      margin-top: 20px;
    }

    .logout-btn:hover {
      background-color: #555;
    }

    .back-btn {
      background-color: #333;
      color: #fff;
      border: none;
      padding: 10px 20px;
      font-size: 18px;
      cursor: pointer;
      border-radius: 5px;
      margin-top: 20px;
    }

    .back-btn:hover {
      background-color: #555;
    }

    .table-container {
      margin-top: 30px;
      overflow: hidden;
      position: relative;
    }

    .table-container .bg-table {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #f0f0ff; /* Light blue background for the background table */
      z-index: -1;
      border-radius: 5px;
    }

    table {
      margin: 0 auto;
      border-collapse: collapse;
      width: 80%;
      background: #fff; /* White background for the main table */
      box-shadow: 0 5px 10px rgba(0, 0, 0, .1);
      border-radius: 5px;
      overflow: hidden;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #9c88ff; /* Pale purple background for header */
      color: #fff; /* White text color for header */
    }

    td {
      background-color: #f0f0f0; /* Pale grey background for cells */
      color: #333; /* Dark text color for cells */
    }

  </style>
</head>
<body>

<div class="container">
  <h1>Admin Control Panel</h1>

  <div class="traffic-light">
    <button class="traffic-btn" onclick="window.location.href='control_traffic.php';">Control Traffic</button>
    
  </div>

  <div class="table-container">
    <div class="bg-table"></div>
    <table>
      <tr>
        <th>Junction A Density</th>
        <th>Junction B Density</th>
        <th>Traffic 1 State</th>
        <th>Traffic 2 State</th>
        <th>Date Time</th>
      </tr>

      <?php
      // Database connection details
      $servername = "localhost";  // Replace with your MySQL server name
      $username = "root";         // Replace with your MySQL username
      $password = "";             // Replace with your MySQL password
      $dbname = "traffic_data";   // Replace with your MySQL database name

      // Create connection
      $conn = new mysqli($servername, $username, $password, $dbname);

      // Check connection
      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }

      // Retrieve all traffic data
      $sql = "SELECT junction_A_density, junction_B_density, traffic1_state, traffic2_state, datetime 
              FROM junction_data 
              ORDER BY datetime DESC"; // Order by datetime column descending

      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
          // Output data of each row
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['junction_A_density']}</td>
                      <td>{$row['junction_B_density']}</td>
                      <td>{$row['traffic1_state']}</td>
                      <td>{$row['traffic2_state']}</td>
                      <td>{$row['datetime']}</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='5'>No data found</td></tr>";
      }

      // Close database connection
      $conn->close();
      ?>

    </table>
  </div>

  <button class="logout-btn" onclick="window.location.href='logout.php';">Logout</button>
  <button class="back-btn" onclick="window.location.href='admin_dashboard.php';">Back</button>

</div>

</body>
</html>
